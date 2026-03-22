export interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'user';
}

export type TravelRequestStatus = 'requested' | 'approved' | 'canceled';

export interface TravelRequest {
  id: number;
  requester_name: string;
  destination: string;
  departure_date: string;
  return_date: string;
  status: TravelRequestStatus;
  approved_at: string | null;
  user_id?: number;
  user?: User;
  approver?: User | null;
  created_at?: string;
  updated_at?: string;
}

export interface PaginatedResponse<T> {
  data: T[];
  links: {
    first: string;
    last: string;
    prev: string | null;
    next: string | null;
  };
  meta: {
    current_page: number;
    from: number;
    last_page: number;
    links: {
      url: string | null;
      label: string;
      active: boolean;
    }[];
    path: string;
    per_page: number;
    to: number;
    total: number;
  };
}

export interface TravelRequestFilters {
  status?: TravelRequestStatus | '';
  destination?: string;
  period_start?: string;
  period_end?: string;
  page?: number;
}

export interface NotificationData {
  message: string;
  travel_request_id?: number;
  status?: TravelRequestStatus;
  [key: string]: any;
}

export interface AppNotification {
  id: string;
  type: string;
  notifiable_type: string;
  notifiable_id: number;
  data: NotificationData;
  read_at: string | null;
  created_at: string;
  updated_at: string;
}
