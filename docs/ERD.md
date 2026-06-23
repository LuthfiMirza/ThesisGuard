# ERD SAIS

```mermaid
erDiagram
    USERS ||--o{ DOCUMENTS : uploads
    DEPARTMENTS ||--o{ COURSES : owns
    COURSES ||--o{ ASSIGNMENTS : has
    ASSIGNMENTS ||--o{ DOCUMENTS : receives

    USERS {
        bigint id PK
        string name
        string student_number UK
        string email UK
        string phone
        string password
        string role
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    DEPARTMENTS {
        bigint id PK
        string code UK
        string name
        timestamp created_at
        timestamp updated_at
    }

    COURSES {
        bigint id PK
        bigint department_id FK
        string code UK
        string name
        tinyint credits
        timestamp created_at
        timestamp updated_at
    }

    ASSIGNMENTS {
        bigint id PK
        bigint course_id FK
        string title
        text description
        timestamp deadline_at
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    DOCUMENTS {
        bigint id PK
        bigint user_id FK
        bigint assignment_id FK nullable
        string title
        string original_filename
        string stored_filename
        string storage_disk
        string storage_path
        string mime_type
        string extension
        bigint size_bytes
        string sha256_hash UK
        string status
        text notes
        timestamp uploaded_at
        timestamp created_at
        timestamp updated_at
    }
```
