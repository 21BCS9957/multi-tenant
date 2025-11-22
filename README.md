# Multi-Tenant SaaS Application - Laravel

A complete multi-tenant SaaS application with dynamic database switching, RBAC, and tenant isolation.

## Features

- ✅ Multi-tenant architecture with tenant isolation
- ✅ Two data isolation strategies: Shared DB & Separate DB
- ✅ Dynamic database connection switching
- ✅ Role-Based Access Control (Admin, Manager, User)
- ✅ Projects CRUD with tenant scoping
- ✅ Middleware-based tenant identification
- ✅ Clean architecture (Controller → Service → Repository)

## Installation

See INSTALLATION.md for complete setup instructions.

## Architecture

- **Tenant Identification**: Query parameter `?tenant=acme`
- **Data Isolation**: Automatic tenant_id scoping or separate database
- **RBAC**: Policy-based access control for all resources
- **Clean Code**: Service layer, Repository pattern, Request validation
