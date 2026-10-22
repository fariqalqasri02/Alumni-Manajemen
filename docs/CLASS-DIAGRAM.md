# Class Diagram Sistem Manajemen Alumni

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +string nim
        +string phone
        +string password
        +datetime email_verified_at
        +isAdmin() bool
    }

    class UserProfile {
        +int id
        +int user_id
        +string address
        +int graduation_year
        +string study_program
        +text education_history
        +text skills
        +text work_experience
        +string current_company
        +string current_position
        +string linkedin_url
    }

    class JobVacancy {
        +int id
        +string title
        +string company
        +string location
        +string employment_type
        +decimal salary_min
        +decimal salary_max
        +date deadline
        +boolean is_published
        +text description
        +text requirements
        +string application_link
        +int created_by
        +published()
    }

    class CareerEvent {
        +int id
        +string title
        +string event_type
        +string location
        +datetime start_at
        +datetime end_at
        +int quota
        +boolean is_published
        +text description
        +int created_by
        +published()
    }

    class EventRegistration {
        +int id
        +int career_event_id
        +int user_id
        +string status
        +datetime registered_at
    }

    class TracerStudy {
        +int id
        +int user_id
        +string employment_status
        +string company_name
        +string job_title
        +int relevance_level
        +int waiting_period_months
        +decimal salary
        +text feedback
        +int survey_year
    }

    class SystemNotification {
        +int id
        +string title
        +text message
        +string type
        +int user_id
        +datetime published_at
    }

    User "1" --> "0..1" UserProfile : memiliki profil
    User "1" --> "0..*" JobVacancy : membuat
    User "1" --> "0..*" CareerEvent : membuat
    User "1" --> "0..*" EventRegistration : mendaftar
    User "1" --> "0..*" TracerStudy : mengisi
    User "1" --> "0..*" SystemNotification : menerima
    CareerEvent "1" --> "0..*" EventRegistration : memiliki pendaftaran
```

Catatan: class `User` merepresentasikan akun admin dan alumni. Perbedaannya ditentukan oleh atribut `role`, yaitu `admin` atau `user`.
