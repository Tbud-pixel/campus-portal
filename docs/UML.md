# UML Diagrams — CampusHub
(GitHub renders these Mermaid diagrams automatically. To export for the report, paste into https://mermaid.live.)

## 1. Use case diagram
```mermaid
flowchart LR
  S([Student]) --> UC1(Register / Login)
  S --> UC2(Search & buy handout)
  S --> UC3(Download paid handout)
  S --> UC4(Search past questions)
  S --> UC5(Find lecturer & phone)
  A([Admin]) --> UC1
  A --> UC6(Manage courses, handouts, past questions)
  A --> UC7(Manage lecturers & status)
  A --> UC8(View sales)
  UC2 -. includes .-> UC9(Send SMS receipt)
  UC9 --> SMS([SMS Provider])
```

## 2. Class diagram
```mermaid
classDiagram
  class User{ +int userId +string fullName +string indexNo +string phone +string role +login() +register() }
  class Course{ +int courseId +string code +string title }
  class Handout{ +int handoutId +string title +decimal price +string filePath }
  class Purchase{ +int purchaseId +decimal amount +string status +datetime paidAt +pay() }
  class PastQuestion{ +int pqId +int examYear +int semester +string filePath }
  class Lecturer{ +int lecturerId +string name +string phone +string office +string hours +string status +updateStatus() }
  class SmsService{ +send(phone, message) }
  Course "1" --> "*" Handout
  Course "1" --> "*" PastQuestion
  User "1" --> "*" Purchase
  Handout "1" --> "*" Purchase
  Purchase ..> SmsService : uses
```

## 3. Sequence diagram — buy a handout (pending, then confirmed)
```mermaid
sequenceDiagram
  actor St as Student
  actor Ad as Admin
  participant W as handouts.php / payments.php
  participant DB as MySQL
  participant SMS as SmsService
  St->>W: Click Buy
  W->>DB: Insert purchase (Pending)
  W->>SMS: send(phone, MoMo number + index no. as reference)
  W-->>St: Pending confirmation
  St->>St: Pays by MoMo using index number
  Ad->>W: Open Payments, check MoMo history, Confirm
  W->>DB: Update purchase to Paid
  W->>SMS: send(phone, receipt with Ref)
  SMS->>DB: Insert sms_log
  St->>W: download.php?id=
  W->>DB: Verify Paid purchase
  W-->>St: PDF file
```

## 4. Activity diagram — access control
```mermaid
flowchart TD
  A([Open page]) --> B{Logged in?}
  B -- No --> L[Go to login]
  B -- Yes --> C{Admin page?}
  C -- Yes --> D{Role is Admin?}
  D -- No --> X[403 Admins only]
  D -- Yes --> P[Show page]
  C -- No --> P
```

## 5. ER diagram
```mermaid
erDiagram
  USERS ||--o{ PURCHASES : makes
  HANDOUTS ||--o{ PURCHASES : "is bought in"
  COURSES ||--o{ HANDOUTS : has
  COURSES ||--o{ PAST_QUESTIONS : has
  USERS { int user_id PK string index_no UK string phone string role }
  COURSES { int course_id PK string code UK string title }
  HANDOUTS { int handout_id PK int course_id FK decimal price string file_path }
  PURCHASES { int purchase_id PK int user_id FK int handout_id FK string status }
  PAST_QUESTIONS { int pq_id PK int course_id FK year exam_year tinyint semester }
  LECTURERS { int lecturer_id PK string name string phone string status }
  SMS_LOG { int sms_id PK string phone text message }
```

