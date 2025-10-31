# Laravel Microservices Demo

A simple demonstration of splitting a monolith into microservices using Laravel, with two services communicating via REST API and deployed using Docker.

## 📋 What This Demo Shows

- ✅ **Two independent Laravel services** (User Service & Order Service)
- ✅ **REST API communication** between services
- ✅ **No database** required (in-memory data for simplicity)
- ✅ **Docker containerization** for each service
- ✅ **Service isolation** and independent deployment

## 🏗️ Architecture

```
┌────────────────────────────────────────────────────────────┐
│                    Docker Network                          │
│                                                            │
│  ┌────────────────────┐         ┌──────────────────────┐   │
│  │  Order Service     │  HTTP   │   User Service       │   │
│  │  (Port 8001)       │ ──────> │   (Port 8000)        │   │
│  │                    │ Request │                      │   │
│  │  Gets order data   │         │  Returns user data   │   │
│  └────────────────────┘         └──────────────────────┘   │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

When you request an order, the **Order Service** automatically calls the **User Service** via REST API to fetch user details - demonstrating true microservices communication!

## 🚀 Quick Start

### Prerequisites

- Docker installed on your system
- Docker Compose installed
- Ports 8000 and 8001 available

> **⚠️ Ubuntu/Linux Users:** Use `sudo` with all docker commands below.

### Step 1: Clone or Navigate to Project

### Step 1: Clone or Navigate to Project

```bash
cd /path/to/microservice-demo
```

### Step 2: Start the Services

```bash
# Build and start both services in background
sudo docker compose up -d --build
```

Wait a few moments for both services to start. You should see containers being built and started.

### Step 3: Verify Services are Running

```bash
# Check running containers
docker ps

# You should see both user-service and order-service running
```

### Step 4: Test the Services

Run these commands to test each service:

**1. Test User Service Health:**
```bash
curl http://localhost:8000
```

Expected response:
```json
{
  "service": "User Service",
  "status": "running",
  "timestamp": "2025-10-31T..."
}
```

**2. Get All Users:**
```bash
curl http://localhost:8000/users
```

Expected response:
```json
[
  {"id": 1, "name": "John Doe", "email": "john@example.com"},
  {"id": 2, "name": "Jane Smith", "email": "jane@example.com"},
  {"id": 3, "name": "Bob Johnson", "email": "bob@example.com"}
]
```

**3. Get Specific User:**
```bash
curl http://localhost:8000/users/1
```

Expected response:
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com"
}
```

**4. Test Order Service Health:**
```bash
curl http://localhost:8001
```

Expected response:
```json
{
  "service": "Order Service",
  "status": "running",
  "timestamp": "2025-10-31T..."
}
```

**5. Get All Orders:**
```bash
curl http://localhost:8001/orders
```

Expected response:
```json
[
  {"id": 1, "user_id": 1, "product": "Laptop", "amount": 1200},
  {"id": 2, "user_id": 2, "product": "Phone", "amount": 800},
  {"id": 3, "user_id": 1, "product": "Mouse", "amount": 25}
]
```

**6. 🌟 THE KEY TEST - Microservice Communication:**
```bash
curl http://localhost:8001/orders/1
```

Expected response (Order Service calls User Service via REST):
```json
{
  "id": 1,
  "user_id": 1,
  "product": "Laptop",
  "amount": 1200,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

**Notice the "user" object is included!** This proves the Order Service successfully called the User Service via REST API to fetch user details.

### Step 5: Stop the Services

```bash
sudo docker compose down
```

##  API Endpoints

### User Service (Port 8000)

| Method | Endpoint      | Description              |
|--------|---------------|--------------------------|
| GET    | `/`           | Health check             |
| GET    | `/users`      | Get all users (3 users)  |
| GET    | `/users/{id}` | Get specific user by ID  |

**Sample Data:**
- User 1: John Doe (john@example.com)
- User 2: Jane Smith (jane@example.com)
- User 3: Bob Johnson (bob@example.com)

### Order Service (Port 8001)

| Method | Endpoint       | Description                                    |
|--------|----------------|------------------------------------------------|
| GET    | `/`            | Health check                                   |
| GET    | `/orders`      | Get all orders (3 orders)                      |
| GET    | `/orders/{id}` | Get order WITH user data (calls User Service)  |

**Sample Data:**
- Order 1: Laptop ($1200) - User 1
- Order 2: Phone ($800) - User 2
- Order 3: Mouse ($25) - User 1

## 🔍 How It Works

### Microservice Communication Flow

1. Client sends request: `GET http://localhost:8001/orders/1`
2. Order Service receives the request
3. Order Service retrieves order data from memory
4. Order Service makes HTTP call: `GET http://user-service:8000/users/1`
5. User Service returns user data
6. Order Service combines both datasets
7. Order Service returns complete response to client

**Key Files:**
- `order-service/routes/web.php` - Contains the REST call to User Service:
  ```php
  $response = Http::get("{$userServiceUrl}/users/{$order['user_id']}");
  $order['user'] = $response->json();
  ```

## 🐳 Docker Commands Reference

```bash
# Start services (foreground - see logs)
sudo docker compose up --build

# Start services (background - detached mode)
sudo docker compose up -d --build

# View logs
sudo docker compose logs -f

# Stop services
sudo docker compose down

# Stop and remove everything
sudo docker compose down -v

# Restart services
sudo docker compose restart

# View running containers
docker ps
```

## 🛠️ Running Without Docker

If you prefer to run without Docker:

**Terminal 1 - User Service:**
```bash
cd user-service
php artisan serve --port=8000
```

**Terminal 2 - Order Service:**
```bash
cd order-service
# Edit .env and set: USER_SERVICE_URL=http://localhost:8000
php artisan serve --port=8001
```

## 📂 Project Structure

```
microservice-demo/
├── docker-compose.yml         # Orchestrates both services
│
├── user-service/              # User microservice
│   ├── app/
│   ├── routes/
│   │   └── web.php           # User API endpoints
│   ├── .env                  # User service config
│   ├── Dockerfile            # User service container
│   └── [Laravel files...]
│
├── order-service/             # Order microservice  
│   ├── app/
│   ├── routes/
│   │   └── web.php           # Order API endpoints + REST call
│   ├── .env                  # Order service config (USER_SERVICE_URL)
│   ├── Dockerfile            # Order service container
│   └── [Laravel files...]
│
└── README.md                  # This file
```

## ❗ Troubleshooting

### Issue: Services can't communicate
**Solution:** 
- Check both services are running: `docker ps`
- Verify `USER_SERVICE_URL=http://user-service:8000` in order-service/.env
- Ensure both services are on the same Docker network

### Issue: Port already in use
**Solution:**
```bash
# Check what's using the port
sudo lsof -i :8000
sudo lsof -i :8001

# Stop the services and try again
sudo docker compose down
sudo docker compose up -d --build
```

### Issue: Permission denied with docker commands
**Solution:**
- Use `sudo` before all docker commands
- Or add your user to docker group:
  ```bash
  sudo usermod -aG docker $USER
  newgrp docker
  ```

### Issue: Changes not reflecting
**Solution:**
```bash
# Force rebuild
sudo docker compose down
sudo docker compose up -d --build --force-recreate
```

## 🎓 What You've Learned

By using this demo, you understand:

1. **Microservices Architecture** - How to split functionality into independent services
2. **Service Communication** - How services talk to each other via REST APIs
3. **Docker Containerization** - How to package services in containers
4. **Service Discovery** - How services find each other (via Docker DNS)
5. **Independent Deployment** - Each service can be deployed separately
6. **API Design** - How to design APIs for microservices

## 🚀 Next Steps to Extend

Want to make it more advanced? Try:

- Add MySQL/PostgreSQL database to each service
- Implement JWT authentication
- Add message queues (RabbitMQ, Redis)
- Create an API Gateway (Nginx, Kong)
- Add caching (Redis)
- Implement circuit breakers for resilience
- Add logging and monitoring (ELK stack)
- Create a third service (e.g., Payment Service)

## 📖 Key Concepts

### Monolith vs Microservices

**Monolith (Before):**
- One codebase
- Shared database
- Deploy everything together
- Hard to scale parts independently

**Microservices (This Demo):**
- Separate codebases (user-service, order-service)
- Independent data stores (in-memory)
- Deploy each service independently
- Scale services individually
- Services communicate via REST

### Why This Matters

This demo shows real-world microservices patterns:
- ✅ Service isolation
- ✅ REST communication
- ✅ Independent deployment
- ✅ Technology flexibility
- ✅ Scalability

## 📄 License

This is a demo project for educational purposes.
