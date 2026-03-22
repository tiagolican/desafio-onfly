# Node image
FROM node:18

# Workdir
WORKDIR /app

# Copia package.json
COPY package*.json ./

# Instala dependências
RUN npm install

# Copia restante
COPY . .

# Expõe porta do Vite
EXPOSE 5173

# Roda o projeto
CMD ["npm", "run", "dev", "--", "--host"]