# 📊 Diagramme des Relations - Base de Données

## Modèle Entité-Relation (MER)

### Vue d'ensemble

```
┌─────────────────────────────────────────────────────────────────┐
│                   SYSTÈME DE GESTION CREFER                     │
└─────────────────────────────────────────────────────────────────┘

        GESTION ACADÉMIQUE
        ═════════════════════
              │
        ┌─────┴─────┬──────────┬──────────┐
        │           │          │          │
    Cycle      Classroom   Course    AcademicYear
    (st_cycles) (st_classrooms) (st_courses) (st_academic_years)
        │           │          │          │
        └─────┬─────┴──────────┴──────────┘
              │
        Profile (profiles)
         (user_type: student|teacher|admin)
              │
              ├─────────→ ProfileAcademicYear
              │           (profile_academic_years)
              │                │
              │         ┌──────┴──────┐
              │         │             │
              │    AcademicYear   Cycle
              │
              ├─────────→ Attendance (st_attendances)
              │              │
              │         ┌────┴────┐
              │         │         │
              │      Course   Practice
              │              (st_practices)
              │
              └─────────→ StudentEvent
                        (st_student_events)


        ADMINISTRATION & AUTRE
        ══════════════════════════
              │
        ┌─────┼─────┐
        │     │     │
    Permission  Internship  Hour
 (st_permissions)(st_internships)(st_hours)


        E-COMMERCE
        ══════════════════════════
              │
        ┌─────┼─────┐
        │     │     │
    Product  Setting
 (eg_products)(eg_settings)
```

---

## Relations Détaillées

### 1️⃣ Cycle (st_cycles)

**Relations Sortantes:**
- `1:N` → Profiles (classroom_id)
- `1:N` → ProfileAcademicYears (cycle_id)

```
Cycle
├── id (PK)
├── name
├── start_date
├── end_date
├── description
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 2️⃣ Classroom (st_classrooms)

**Relations Sortantes:**
- `1:N` → Profiles (classroom_id)
- `1:N` → ProfileAcademicYears (class_id)

```
Classroom
├── id (PK)
├── name
├── description
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 3️⃣ Course (st_courses)

**Relations Sortantes:**
- `1:N` → Attendances (course_id)

```
Course
├── id (PK)
├── name
├── code
├── description
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 4️⃣ AcademicYear (st_academic_years)

**Relations Sortantes:**
- `1:N` → ProfileAcademicYears (academic_year_id)

```
AcademicYear
├── id (PK)
├── name
├── status
├── start_date
├── end_date
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 5️⃣ Hour (st_hours)

**Modèle Simple** - Créneaux horaires

```
Hour
├── id (PK)
├── time_slot
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 6️⃣ Profile (profiles) - ⭐ CENTRAL

**Le cœur du système - Remplace Student, Teacher, Admin**

```
Profile
├── id (PK)
├── user_id (nullable)
├── cycle_id (FK → st_cycles)
├── classroom_id (FK → st_classrooms)
├── email
├── phone
├── first_name
├── last_name
├── avatar
├── sex
├── dob (date of birth)
├── pob (place of birth)
├── nationality
├── subjects_taught (text)
├── prefecture
├── last_degree
├── degree_date
├── user_type (ENUM: student|teacher|admin)
├── address (JSON)
│   ├── street
│   ├── city
│   ├── zipcode
│   ├── country
│   └── ...
├── emergency (JSON)
│   ├── contact_name
│   ├── phone
│   ├── relationship
│   └── ...
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

**Relations Entrantes/Sortantes:**
```
Profile
│
├── BelongsTo → Cycle (cycle_id)
├── BelongsTo → Classroom (classroom_id)
│
├── HasMany → ProfileAcademicYear (student_id)
├── HasMany → Attendance (target_id)
├── HasMany → StudentEvent (target_id)
│
└── Computed: full_name
```

---

### 7️⃣ ProfileAcademicYear (profile_academic_years)

**Historique académique d'un étudiant**

```
ProfileAcademicYear
├── id (PK)
├── student_id (FK → profiles)
├── academic_year_id (FK → st_academic_years)
├── cycle_id (FK → st_cycles)
├── enrollmentStatus (varchar)
│   ├── enrolled
│   ├── dropped
│   ├── graduated
│   └── suspended
├── class_id (FK → st_classrooms, nullable)
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

**Relations:**
```
ProfileAcademicYear
├── BelongsTo → Profile (student_id)
├── BelongsTo → AcademicYear (academic_year_id)
├── BelongsTo → Cycle (cycle_id)
└── BelongsTo → Classroom (class_id)
```

---

### 8️⃣ Practice (st_practices)

**Travaux pratiques et ateliers**

```
Practice
├── id (PK)
├── name
├── date
├── start_date
├── end_date
├── description (text)
├── notes (text)
├── practiceType
├── practiceStatus
├── practiceLocation
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

**Relations Sortantes:**
- `1:N` → Attendances (practice_id)

---

### 9️⃣ Attendance (st_attendances) - ⭐ IMPORTANT

**Suivi détaillé des présences**

```
Attendance
├── id (PK)
├── date (DATE)
├── target_id (FK → profiles)
├── is_student (boolean) - distingue étudiant/prof
├── course_id (FK → st_courses, nullable)
├── is_for_day (boolean) - journée complète ou créneaux
├── practice_id (FK → st_practices, nullable)
├── time_slot (varchar, nullable)
├── is_late (boolean)
├── notes (varchar)
├── reasons (varchar)
│   ├── excused
│   ├── medical
│   ├── justified
│   └── unjustified
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

**Relations:**
```
Attendance
├── BelongsTo → Profile (target_id)
├── BelongsTo → Course (course_id, nullable)
└── BelongsTo → Practice (practice_id, nullable)
```

**Scénarios d'utilisation:**
```
1. Présence à un cours
   ├── course_id = 1
   ├── practice_id = NULL
   └── is_for_day = true/false

2. Présence à une pratique
   ├── course_id = NULL
   ├── practice_id = 1
   └── is_for_day = false

3. Présence à la journée
   ├── course_id = NULL
   ├── practice_id = NULL
   └── is_for_day = true
```

---

### 🔟 StudentEvent (st_student_events)

**Événements liés aux profils**

```
StudentEvent
├── id (PK)
├── title
├── description
├── date (DATE)
├── event_type (varchar)
│   ├── enrollment
│   ├── graduation
│   ├── award
│   ├── disciplinary
│   └── other
├── target_id (FK → profiles)
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

**Relations:**
- BelongsTo → Profile (target_id)

---

### 1️⃣1️⃣ Permission (st_permissions)

**Gestion des congés et permissions**

```
Permission
├── id (PK)
├── title
├── description
├── observations
├── number_of_days
├── is_active (boolean)
├── start_date (DATE)
├── end_date (DATE)
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 1️⃣2️⃣ Internship (st_internships)

**Gestion des stages**

```
Internship
├── id (PK)
├── title
├── description
├── startDate (DATE)
├── endDate (DATE)
├── duration (varchar)
├── report (varchar) - URL/chemin du rapport
├── company (varchar)
├── place (varchar)
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 1️⃣3️⃣ Product (eg_products)

**Produits pour e-commerce**

```
Product
├── id (PK)
├── name
├── description
├── thumbnail (varchar)
├── price (varchar)
├── images (JSON array)
│   ├── [0] → URL
│   ├── [1] → URL
│   └── ...
├── is_active (boolean)
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

### 1️⃣4️⃣ Setting (eg_settings)

**Paramètres globaux du système**

```
Setting
├── id (PK)
├── landing_title (JSON)
├── vision_title (JSON)
├── vision_texts (JSON)
├── advantages_title
├── tips_title
├── socials (JSON array)
│   ├── facebook
│   ├── instagram
│   ├── twitter
│   └── ...
├── created_at
├── updated_at
└── deleted_at (SoftDelete)
```

---

## 🔄 Flux de Données Typiques

### Flux 1: Inscription d'un Étudiant

```
1. Créer Profile (user_type = 'student')
   └─ first_name, last_name, email, etc.
   └─ cycle_id, classroom_id
   
2. Créer ProfileAcademicYear
   └─ student_id = Profile.id
   └─ academic_year_id, cycle_id, class_id
   └─ enrollmentStatus = 'enrolled'
   
3. Résultat: Étudiant inscrit et prêt pour les cours
```

### Flux 2: Enregistrement des Présences

```
1. Créer Attendance
   └─ date = aujourd'hui
   └─ target_id = Profile.id (étudiant)
   └─ course_id = 1
   └─ is_late = false
   
2. Résultat: Présence enregistrée pour analyse
```

### Flux 3: Suivi Académique Complet

```
Profile (étudiant)
   ↓
ProfileAcademicYear (année 2025-2026)
   ├─ Cycle: L1
   ├─ Class: Salle A101
   └─ Status: enrolled
   
   ↓
Attendances (28 jours de décembre)
   ├─ Course 1: 12/12 présent
   ├─ Course 2: 10/12 (2 absences)
   └─ Practice: 8/8 présent
```

---

## 🎯 Points Clés

✅ **Unicité des Profils**: Une seule table pour tous les utilisateurs
✅ **Flexibilité**: JSON pour adresses et contacts d'urgence
✅ **Traçabilité**: Soft deletes et timestamps complets
✅ **Relations Riches**: Toutes les connexions académiques
✅ **Multi-contexte**: Présences pour cours, pratiques, journées
✅ **Extensibilité**: Enums et JSON pour futures extensions

---

**Schéma conçu pour scalabilité et flexibilité! 🚀**
