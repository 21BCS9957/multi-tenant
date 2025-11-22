# Architecture Documentation

## Overview

This Multi-Tenant SaaS application implements a flexible architecture supporting both shared and separate database isolation strategies.

## Core Components

### 1. Tenant Identification Layer

**Middleware Stack:**
- `TenantIdentificationMiddleware` - Identifies tenant from query parameter or header
- `BlockInactiveTenantMiddleware` - Blocks access for inactive tenants
- `DynamicDatabaseSwitcherMiddleware` - Switches database connection dynamically

**Flow:**
```
Request → Identify Tenant → Check Active Status → Switch Database → Process Request
```

### 2. Data Isolation Strategies

#### A) Shared Database Strategy
- All tenants share the same database
- Data isolated using `tenant_id` column
- Global scope automatically filters queries
- Automatic `tenant_id` injection on create

**Pros:**
- Easier to manage
- Lower infrastructure cost
- Simpler backups

**Cons:**
- Risk of data leakage if not properly scoped
- Performance can degrade with many tenants

#### B) Separate Database Strategy
- Each tenant has dedicated database
- Complete data isolation
- Dynamic connection switching per request

**Pros:**
- Complete data isolation
- Better security
- Independent scaling
- Easier tenant-specific backups

**Cons:**
- Higher infrastructure cost
- More complex management
- Schema migrations need to run per tenant

### 3. RBAC Implementation

**Roles:**
- **Admin**: Full CRUD access to all resources
- **Manager**: Can view, create, and update (no delete)
- **User**: Read-only access

**Implementation:**
- Policy-based authorization (`ProjectPolicy`)
- Role-permission mapping in database
- Gate definitions for role checks
- Middleware integration with `authorizeResource()`

### 4. Clean Architecture Layers

```
Controller → Service → Repository → Model
```

**Benefits:**
- Separation of concerns
- Testable business logic
- Reusable components
- Easy to maintain

## Database Schema

### Master Database (multitenant_master)
```
tenants
├── id
├── name
├── tenant_code (unique)
├── isolation_strategy (shared|separate)
├── database_name
├── is_active
└── metadata (JSON)
```

### Tenant Database (shared or separate)
```
users
├── id
├── tenant_id (nullable for separate DB)
├── name
├── email
└── password

roles
├── id
├── name
├── slug
└── permissions (JSON)

role_user
├── user_id
└── role_id

projects
├── id
├── tenant_id (nullable for separate DB)
├── name
├── description
├── status
├── created_by
└── timestamps
```

## Request Flow Example

### Creating a Project

1. **Request arrives**: `POST /api/projects?tenant=acme`
2. **TenantIdentificationMiddleware**: Loads tenant "acme" from master DB
3. **BlockInactiveTenantMiddleware**: Verifies tenant is active
4. **DynamicDatabaseSwitcherMiddleware**: 
   - If shared: Uses main DB with tenant_id scoping
   - If separate: Switches to acme's dedicated database
5. **Authentication**: Sanctum validates token
6. **Authorization**: ProjectPolicy checks if user can create
7. **Controller**: Validates request data
8. **Service**: Adds business logic (created_by, tenant_id)
9. **Repository**: Persists to database
10. **Response**: Returns created project

## Security Considerations

### Tenant Isolation
- Global scopes prevent cross-tenant data access
- Middleware enforces tenant context on every request
- Database-level isolation for separate strategy

### RBAC
- Policy-based authorization
- Role checks before any mutation
- Permission validation at multiple layers

### Data Validation
- Request validation classes
- Type casting in models
- Database constraints

## Scaling Strategies

### Horizontal Scaling
- Load balancer distributes requests
- Stateless application design
- Session stored in database/Redis

### Database Scaling
- Read replicas for shared database
- Separate databases can be on different servers
- Connection pooling for performance

### Caching
- Cache tenant metadata
- Cache user roles/permissions
- Query result caching

## Testing Strategy

### Feature Tests
- Tenant isolation verification
- RBAC permission checks
- API endpoint functionality

### Unit Tests
- Service layer logic
- Repository methods
- Model relationships

### Integration Tests
- Middleware chain
- Database switching
- Authentication flow
