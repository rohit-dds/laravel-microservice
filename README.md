# Laravel Microservices Architecture

A hands-on project focused on learning, designing, and implementing **Microservices Architecture using Laravel**.

This project explores how multiple independent Laravel applications can work together to form a distributed e-commerce platform. It focuses on practical implementation, inter-service communication, independent databases, API Gateway patterns, distributed transactions, fault tolerance, and other real-world microservices challenges.

The entire development environment is designed to run locally using PHP and MySQL, **without requiring Docker**.

---

## Project Overview

The goal is to build a Multi-Vendor E-Commerce and Order Management System using independently developed Laravel microservices.

The platform will allow users to authenticate, browse products, place orders, manage inventory, and process payments.

Each microservice will operate as an independent Laravel application with its own responsibilities and database.

## Architecture

The initial architecture consists of an API Gateway and five independent microservices.

```text
                         Client / Postman
                                |
                                |
                         API Gateway
                           :8000
                                |
              +-----------------+-----------------+
              |                 |                 |
         Auth Service     Product Service     Order Service
           :8001              :8002              :8003
              |                 |                 |
           auth_db          product_db          order_db
                                |
                   +------------+------------+
                   |                         |
             Inventory Service          Payment Service
                  :8004                     :8005
                   |                         |
              inventory_db               payment_db
```

### Project Structure

```text
laravel-microservices/
│
├── api-gateway/
│
├── auth-service/
│
├── product-service/
│
├── order-service/
│
├── inventory-service/
│
└── payment-service/
```

Each directory contains a separate Laravel application.

## Microservices

| Service | Port | Responsibility | Database |
|---|---:|---|---|
| API Gateway | 8000 | Central entry point and request routing | Not required initially |
| Auth Service | 8001 | Registration, login, authentication and authorization | auth_db |
| Product Service | 8002 | Product catalog and product management | product_db |
| Order Service | 8003 | Order creation and order lifecycle | order_db |
| Inventory Service | 8004 | Stock management and inventory reservation | inventory_db |
| Payment Service | 8005 | Payment processing and transaction management | payment_db |

**Important:** Each microservice owns its database. One service must not directly query or modify another service's database.

## Technology Stack

- **Backend:** Laravel 12
- **Programming Language:** PHP 8.3
- **Database:** MySQL
- **API Communication:** REST APIs and Laravel HTTP Client
- **Authentication:** Laravel Sanctum
- **Message Broker:** RabbitMQ (planned)
- **Caching:** Redis (planned)
- **Testing:** Postman and Laravel PHPUnit/Pest
- **Version Control:** Git and GitHub
- **Local Environment:** Windows, PowerShell and PHP Artisan

## Local Development Setup

This project is intentionally configured to run without Docker.

### Prerequisites

Install the following:

- PHP 8.3
- Composer
- MySQL
- Git
- Postman (recommended)

### 1. Clone the Repository

```bash
git clone <repository-url>

cd laravel-microservices
```

### 2. Configure Individual Services

Each service is an independent Laravel application.

For each service:

```bash
cd api-gateway

composer install

copy .env.example .env

php artisan key:generate
```

Repeat the setup for the other services.

### 3. Configure Environment Variables

Each service should have its own `.env` configuration and database connection.

For the API Gateway, configure:

```env
AUTH_SERVICE_URL=http://127.0.0.1:8001
PRODUCT_SERVICE_URL=http://127.0.0.1:8002
ORDER_SERVICE_URL=http://127.0.0.1:8003
INVENTORY_SERVICE_URL=http://127.0.0.1:8004
PAYMENT_SERVICE_URL=http://127.0.0.1:8005
```

Create the following MySQL databases:

```sql
CREATE DATABASE auth_db;
CREATE DATABASE product_db;
CREATE DATABASE order_db;
CREATE DATABASE inventory_db;
CREATE DATABASE payment_db;
```

Configure the appropriate database credentials in each service's `.env` file.

### 4. Run Database Migrations

Run migrations independently inside each microservice:

```bash
php artisan migrate
```

### 5. Start Individual Services

Open separate terminal windows and start each application.

**API Gateway**

```bash
cd api-gateway
php artisan serve --port=8000
```

**Auth Service**

```bash
cd auth-service
php artisan serve --port=8001
```

**Product Service**

```bash
cd product-service
php artisan serve --port=8002
```

**Order Service**

```bash
cd order-service
php artisan serve --port=8003
```

**Inventory Service**

```bash
cd inventory-service
php artisan serve --port=8004
```

**Payment Service**

```bash
cd payment-service
php artisan serve --port=8005
```

All services can now communicate with each other over HTTP.

## API Gateway

The API Gateway acts as the central entry point for client requests.

Instead of exposing every microservice directly to clients, requests are routed through the Gateway.

### Responsibilities

- Centralized request routing.
- Inter-service request forwarding.
- Authentication and authorization checks.
- Request validation where appropriate.
- Error handling.
- Request timeouts.
- Rate limiting.
- Request tracking and correlation IDs.

### Example Request

Instead of accessing Product Service directly:

```http
GET http://127.0.0.1:8002/api/products
```

Clients will use:

```http
GET http://127.0.0.1:8000/api/products
```

The Gateway forwards the request to Product Service and returns its response.

## Learning Roadmap

This project is being developed incrementally to understand microservices architecture through practical implementation.

### Phase 1: Microservice Fundamentals

- [x] Create independent Laravel applications.
- [ ] Configure independent databases.
- [ ] Understand service boundaries.
- [ ] Implement basic REST APIs.
- [ ] Establish communication between services.
- [ ] Implement initial custom API Gateway.

### Phase 2: API Gateway

- [ ] Implement centralized routing.
- [ ] Implement dynamic service registration.
- [ ] Implement request forwarding.
- [ ] Handle unavailable services.
- [ ] Implement standardized API responses.
- [ ] Introduce request correlation IDs.

### Phase 3: Authentication and Authorization

- [ ] Implement registration and login.
- [ ] Integrate Laravel Sanctum.
- [ ] Implement token validation.
- [ ] Implement service-to-service authentication.
- [ ] Forward authenticated user context.
- [ ] Implement role-based authorization.

### Phase 4: Inter-Service Communication

- [ ] Implement synchronous HTTP communication.
- [ ] Understand asynchronous communication.
- [ ] Implement Laravel queues.
- [ ] Integrate RabbitMQ.
- [ ] Implement event-driven communication.
- [ ] Handle duplicate messages and failed jobs.

### Phase 5: Business Workflow

- [ ] Implement product management.
- [ ] Implement order creation.
- [ ] Implement inventory reservation.
- [ ] Implement payment processing.
- [ ] Implement order status management.
- [ ] Handle payment and inventory failures.

### Phase 6: Distributed Transactions

- [ ] Understand distributed transaction challenges.
- [ ] Implement the Saga Pattern.
- [ ] Implement compensating transactions.
- [ ] Handle partial transaction failures.
- [ ] Implement idempotency.

### Phase 7: Fault Tolerance and Reliability

- [ ] Implement request timeouts.
- [ ] Implement retry mechanisms.
- [ ] Implement circuit breakers.
- [ ] Handle service failures.
- [ ] Implement dead-letter handling.
- [ ] Introduce service health checks.

### Phase 8: Monitoring and Production Readiness

- [ ] Implement centralized logging.
- [ ] Implement distributed tracing.
- [ ] Introduce OpenTelemetry.
- [ ] Implement API versioning.
- [ ] Configure independent service deployments.
- [ ] Introduce CI/CD pipelines.
- [ ] Review security and performance.

## Real-World Challenges to Explore

The project will intentionally explore scenarios that commonly occur in distributed systems.

| Challenge | Concept to Learn |
|---|---|
| Product Service becomes unavailable | Fault tolerance |
| Payment succeeds but order update fails | Distributed transactions |
| Inventory reservation succeeds but payment fails | Saga Pattern |
| Same payment request arrives multiple times | Idempotency |
| Queue messages are delivered repeatedly | Message deduplication |
| One service responds slowly | Timeouts and circuit breakers |
| A service changes its API response | API versioning and contracts |
| Tracking a request across multiple services | Distributed tracing |
| Independent service deployments | Deployment isolation |

## Architectural Principles

The following principles will guide the implementation:

1. **Database per Service:** Every microservice owns its data.
2. **Independent Deployment:** Services should be independently deployable.
3. **Loose Coupling:** Services communicate through defined APIs and events.
4. **Single Responsibility:** Each service owns a specific business capability.
5. **Failure Isolation:** A service failure should not unnecessarily bring down the entire system.
6. **API Gateway:** Client requests enter through a centralized gateway.
7. **Eventual Consistency:** Distributed data updates may not happen immediately.
8. **Observability:** Requests and failures should be traceable across services.

## Project Goals

By completing this project, the objective is to gain practical experience with:

- Designing microservices architecture with Laravel.
- Understanding service boundaries and responsibilities.
- Developing independent Laravel applications.
- Implementing custom API Gateways.
- Managing independent databases.
- Implementing synchronous and asynchronous communication.
- Handling distributed transactions.
- Understanding fault tolerance and service reliability.
- Debugging real-world distributed system problems.
- Preparing Laravel microservices for production deployment.

---

## Development Philosophy

This is an educational, hands-on engineering project.

The objective is not simply to split a monolithic Laravel application into multiple projects. It is to understand the architectural decisions, trade-offs, communication patterns, and operational challenges involved in building distributed applications.

**Build it. Break it. Debug it. Understand it.**