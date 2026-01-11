# Ghana Senior High School Learning Management System (LMS)

## Project Overview
A complete Learning Management System designed for Senior High Schools in Ghana, optimized for low bandwidth environments and mobile-first usage.

---

## Tech Stack (Mandatory)
| Component | Technology |
|-----------|------------|
| Backend | Laravel 12.x |
| Frontend | Blade + Tailwind CSS |
| Database | MySQL |
| Authentication | Laravel Breeze |
| Architecture | MVC + Service Layer |
| API Style | REST (where needed) |
| Version Control | Git |
| Deployment Target | Linux VPS (Nginx) |

---

## Design Constraints
- ✅ Optimize for low internet bandwidth
- ✅ Minimize JavaScript where possible
- ✅ Mobile-first design
- ✅ Offline-friendly where feasible
- ✅ Simple, clear UI for teachers and students
- ✅ Cost-effective hosting and maintenance
- ✅ Secure by default

---

## User Roles
1. **Super Admin** - Full system access, manage schools and global settings
2. **School Admin** - Manage school-level operations, teachers, students
3. **Teacher** - Manage classes, materials, assignments, grades
4. **Student** - Access materials, submit assignments, view grades
5. **Parent** - Read-only access to student progress

---

## Functional Requirements

### Core Features
- [x] Role-based authentication and authorization
- [x] Class, subject, and academic year management
- [x] Upload and manage learning materials (PDF, DOCX, Video links)
- [x] Assignment creation, submission, and grading
- [x] Quiz and examination system with auto-grading
- [x] Attendance tracking per class
- [x] Student performance analytics
- [x] Announcement and notification system
- [x] Parent access to student progress
- [x] Audit logs for critical actions

---

## Ghana-Specific Considerations
- **Bandwidth**: Compress images, lazy load content, minimize HTTP requests
- **Mobile Usage**: 70%+ users on mobile devices
- **Power Outages**: Auto-save forms, session persistence
- **Cost**: Minimize data transfer, optimize for prepaid data users
- **Devices**: Support older Android devices and basic browsers

---

## Ghana SHS Grading System
| Score Range | Grade | Interpretation |
|-------------|-------|----------------|
| 80-100 | A1 | Excellent |
| 75-79 | B2 | Very Good |
| 70-74 | B3 | Good |
| 65-69 | C4 | Credit |
| 60-64 | C5 | Credit |
| 55-59 | C6 | Credit |
| 50-54 | D7 | Pass |
| 45-49 | E8 | Pass |
| 0-44 | F9 | Fail |

---

## Version History
| Version | Date | Description |
|---------|------|-------------|
| 0.1.0 | 2026-01-10 | Initial project setup |
