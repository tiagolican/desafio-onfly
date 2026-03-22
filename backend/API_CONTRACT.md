# API Contract - Travel Requests System

This document outlines the API specifications for the Corporate Travel Requests System. It serves as a single source of truth for frontend developers to integrate with the backend securely and efficiently.

---

## 1. Overview
The API is built using **Laravel 11+** and provides endpoints for users to manage their travel requests, and for administrators to review and update the status of those requests.

All responses (except for explicit 404, 401, 403, 500) return JSON following Laravel's standard Resource wrapping (usually under the `data` key).

---

## 2. Authentication
The API uses **Laravel Sanctum** for token-based authentication.

- **Header Required:** `Authorization: Bearer {token}`
- **Accept Header:** `Accept: application/json`

### Login Endpoint (Public)
`POST /api/login`

**Request:**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```
**Response (200 OK):**
```json
{
  "token": "1|abcdef123456..."
}
```

---

## 3. Schemas

### Enums

#### `UserRole`
- `user`: Standard user, can only view and create their own travel requests.
- `admin`: System administrator, can view all requests and update their statuses.

#### `TravelRequestStatus`
- `requested`: Initial state when created.
- `approved`: Approved by an admin.
- `canceled`: Canceled by an admin.

### Entity: TravelRequest (Resource Payload)
When fetching a Travel Request, this is the JSON structure returned:

```json
{
  "id": 1,
  "requester_name": "John Doe",
  "destination": "New York, USA",
  "departure_date": "2024-12-01",
  "return_date": "2024-12-10",
  "status": "requested",
  "approved_at": null,
  "user": {
    "id": 5,
    "name": "John Doe"
  },
  "approver": null,
  "created_at": "2024-05-20 10:00:00",
  "updated_at": "2024-05-20 10:00:00"
}
```
*Note: `user` and `approver` are conditionally loaded and might not appear if relationships are not requested/loaded by the server, though they are currently eagerly loaded in list/show endpoints.*

---

## 4. Endpoints

### 4.1. List Travel Requests
`GET /api/travel-requests`

Fetches a paginated list of travel requests.
- **Admin**: Sees all requests.
- **User**: Sees only their own requests.

**Query Parameters (Filters):**
- `status` (string, optional): Filter by exact status (`requested`, `approved`, `canceled`).
- `destination` (string, optional): Partial match for destination name.
- `period_start` (date YYYY-MM-DD, optional): Requires `period_end` to work.
- `period_end` (date YYYY-MM-DD, optional): Requires `period_start` to work.
- `page` (int, optional): Pagination page number (default: 15 items per page).

**Response (200 OK):**
```json
{
  "data": [
    { /* TravelRequest Schema */ },
    { /* TravelRequest Schema */ }
  ],
  "links": { /* Pagination Links */ },
  "meta": { /* Pagination Meta (current_page, last_page, total) */ }
}
```

### 4.2. Show Travel Request
`GET /api/travel-requests/{id}`

Fetches a specific travel request by ID.

**Response (200 OK):**
```json
{
  "data": { /* TravelRequest Schema */ }
}
```
**Errors:**
- `403 Forbidden`: If a standard user tries to access a request that does not belong to them.
- `404 Not Found`: If ID doesn't exist.

### 4.3. Create Travel Request
`POST /api/travel-requests`

Creates a new travel request for the authenticated user.

**Request Body:**
```json
{
  "destination": "Paris, France",
  "departure_date": "2024-06-01",
  "return_date": "2024-06-15"
}
```

**Validation Rules:**
- `destination`: Required, string, max 255 chars.
- `departure_date`: Required, valid date, must be today or a future date (`>= today`).
- `return_date`: Required, valid date, must be after or equal to the departure date.

**Response (201 Created):**
```json
{
  "data": { /* TravelRequest Schema (status will be "requested") */ }
}
```

### 4.4. Update Travel Request Status
`PATCH /api/travel-requests/{id}/status`

Updates the status of an existing request. **Admin only.**

**Request Body:**
```json
{
  "status": "approved" 
}
```

**Validation Rules:**
- `status`: Required. Must be exactly one of: `requested`, `approved`, `canceled`.

**Response (200 OK):**
```json
{
  "data": { /* Updated TravelRequest Schema */ }
}
```
**Errors:**
- `403 Forbidden`: If a standard user attempts to call this endpoint.
- `500 Internal Server Error` (Domain Exception): If attempting an invalid transition (e.g., from `approved` to `canceled`).

---

## 5. Business Rules & Constraints

1. **Visibility (Scope Owned By)**
   - Standard users cannot view or manipulate data belonging to other users. The API strictly filters lists and blocks direct ID access via Policies.

2. **Immutability of Requester Name**
   - The `requester_name` is locked at the database level when created. It is filled automatically using the authenticated user's name.

3. **Status Transitions (State Machine)**
   - The initial status is always `requested`.
   - Valid transitions:
     - `requested` -> `approved`
     - `requested` -> `canceled`
   - Invalid transitions (Throws Exception):
     - `approved` -> anything
     - `canceled` -> anything
   - An approved or canceled request is considered final (closed).

4. **Approval Auditing**
   - When a request is changed to `approved`, the API automatically sets the `approved_at` timestamp and assigns the `approved_by_user_id` to the Admin who executed the request.

5. **Notifications**
   - Whenever the status of a travel request changes (approved or canceled), the API asynchronously dispatches a notification (Email/Log) to the original requester.

---

## 6. Expected Frontend Flow

1. **Authentication:** 
   - User submits credentials to `/api/login`.
   - Frontend stores the received `token`.
   - All subsequent requests must include `Authorization: Bearer {token}`.
2. **Dashboard (List):**
   - GET `/api/travel-requests`.
   - Use the meta pagination data to build a paginator.
   - Send query parameters (`status`, `destination`, `period_start`, `period_end`) to filter the table.
3. **Creation:**
   - Display a form with Destination, Departure Date, and Return Date.
   - Frontend validation should match backend rules (Departure >= Today, Return >= Departure).
   - POST to `/api/travel-requests`.
4. **Admin Actions:**
   - If the logged-in user has `role === 'admin'` (info must be fetched/known by the frontend from a user profile endpoint if implemented), show "Approve" and "Cancel" buttons on `requested` items.
   - Send PATCH to `/api/travel-requests/{id}/status` with the new status.
   - Handle potential 500 errors if an invalid transition is somehow triggered.