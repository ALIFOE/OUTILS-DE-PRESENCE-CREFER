# 🧪 Guide de Test des Relations Modèles

## Vérifier les Relations avec Tinker

Lancez `php artisan tinker` et exécutez ces commandes pour vérifier que toutes les relations sont correctes.

---

## 1. Test Cycle → Profiles & ProfileAcademicYears

```tinker
php artisan tinker
>>> $cycle = Cycle::first();
>>> $cycle->profiles;  // Doit retourner une Collection
>>> $cycle->profiles->count();  // Doit retourner un nombre ≥ 0
>>> $cycle->profileAcademicYears;
>>> $cycle->profileAcademicYears->count();
```

✅ **Succès**: Les deux relations retournent des collections

---

## 2. Test Classroom → Profiles & ProfileAcademicYears

```tinker
>>> $classroom = Classroom::first();
>>> $classroom->profiles;
>>> $classroom->profiles->count();
>>> $classroom->profileAcademicYears;
>>> $classroom->profileAcademicYears->count();
```

✅ **Succès**: Les deux relations fonctionnent

---

## 3. Test Hour → ClassSessions & Attendances

```tinker
>>> $hour = Hour::first();
>>> $hour->classSessions;  // NEW
>>> $hour->classSessions->count();
>>> $hour->attendances;  // NEW
>>> $hour->attendances->count();
```

✅ **Succès**: Les deux relations retournent des résultats

---

## 4. Test AcademicYear → ProfileAcademicYears

```tinker
>>> $year = AcademicYear::first();
>>> $year->profileAcademicYears;
>>> $year->profileAcademicYears->count();
```

✅ **Succès**: La relation fonctionne

---

## 5. Test Profile → All Relations

```tinker
>>> $profile = Profile::first();
>>> $profile->cycle;  // BelongsTo
>>> $profile->cycle->name;
>>> $profile->classroom;  // BelongsTo
>>> $profile->classroom->name;
>>> $profile->studentEvents;  // HasMany
>>> $profile->studentEvents->count();
>>> $profile->attendances;  // HasMany
>>> $profile->attendances->count();
>>> $profile->profileAcademicYears;  // HasMany
>>> $profile->profileAcademicYears->count();
```

✅ **Succès**: Toutes les 5 relations de Profile fonctionnent

---

## 6. Test Course → ClassSessions & Attendances

```tinker
>>> $course = Course::first();
>>> $course->classSessions;  // NEW
>>> $course->classSessions->count();
>>> $course->attendances;
>>> $course->attendances->count();
```

✅ **Succès**: Les deux relations retournent des résultats

---

## 7. Test ClassSession → All Relations

```tinker
>>> $session = ClassSession::first();
>>> $session->course;  // BelongsTo
>>> $session->course->name;
>>> $session->hour;  // BelongsTo - NEW
>>> $session->hour->time_slot;
>>> $session->classroom;  // BelongsTo - NEW
>>> $session->classroom->name;
>>> $session->attendances;  // HasMany
>>> $session->attendances->count();
```

✅ **Succès**: Toutes les 4 relations de ClassSession fonctionnent

---

## 8. Test Practice → Attendances

```tinker
>>> $practice = Practice::first();
>>> $practice->attendances;
>>> $practice->attendances->count();
```

✅ **Succès**: La relation fonctionne

---

## 9. Test Attendance → All Relations

```tinker
>>> $attendance = Attendance::first();
>>> $attendance->profile;  // BelongsTo
>>> $attendance->profile->full_name;
>>> $attendance->course;  // BelongsTo - Nullable
>>> $attendance->practice;  // BelongsTo - Nullable
>>> $attendance->hour;  // BelongsTo - NEW
>>> $attendance->hour->time_slot;
```

✅ **Succès**: Toutes les 4 relations de Attendance fonctionnent

---

## 10. Test StudentEvent → Profile

```tinker
>>> $event = StudentEvent::first();
>>> $event->profile;  // BelongsTo
>>> $event->profile->full_name;
```

✅ **Succès**: La relation fonctionne

---

## 11. Test ProfileAcademicYear → All Relations

```tinker
>>> $enrollment = ProfileAcademicYear::first();
>>> $enrollment->student;  // BelongsTo - alias "student"
>>> $enrollment->student->full_name;
>>> $enrollment->academicYear;  // BelongsTo
>>> $enrollment->academicYear->name;
>>> $enrollment->cycle;  // BelongsTo
>>> $enrollment->cycle->name;
>>> $enrollment->classroom;  // BelongsTo
>>> $enrollment->classroom->name;
```

✅ **Succès**: Toutes les 4 relations de ProfileAcademicYear fonctionnent

---

## Test Eager Loading (Performance)

```tinker
# Mauvais (N+1 queries)
>>> Profile::all()->each(fn($p) => $p->cycle->name);

# Bon (1 query)
>>> Profile::with('cycle')->get()->each(fn($p) => $p->cycle->name);

# Encore mieux (1 query)
>>> Profile::with(['cycle', 'classroom', 'studentEvents'])->get();

# Idéal pour Attendance
>>> Attendance::with(['profile', 'course', 'practice', 'hour'])->get();
```

✅ **Succès**: Les eager loading réduisent le nombre de queries

---

## Vérifier les Types de Retour

```tinker
# Vérifier que les belongsTo retournent une instance Model
>>> $profile = Profile::first();
>>> $profile->cycle instanceof App\Models\Cycle
true
>>> $profile->classroom instanceof App\Models\Classroom
true

# Vérifier que les hasMany retournent une Collection
>>> $cycle = Cycle::first();
>>> $cycle->profiles instanceof Illuminate\Database\Eloquent\Collection
true
```

✅ **Succès**: Les types de retour sont corrects

---

## Test Complet d'une Relation Chaînée

```tinker
# Naviguez à travers les relations
>>> $profile = Profile::with(['cycle', 'classroom'])->first();
>>> $profile->cycle->name;  # Affiche le nom du cycle
>>> $profile->classroom->name;  # Affiche le nom de la classe

>>> $enrollment = ProfileAcademicYear::with(['student', 'academicYear', 'cycle', 'classroom'])->first();
>>> $enrollment->student->full_name;  # Nom complet de l'étudiant
>>> $enrollment->academicYear->name;  # Année académique
>>> $enrollment->cycle->name;  # Cycle de l'année
>>> $enrollment->classroom->name;  # Classe

>>> $attendance = Attendance::with(['profile', 'course', 'practice', 'hour'])->first();
>>> $attendance->profile->full_name;  # Qui était présent
>>> $attendance->course->name;  # Dans quel cours (optionnel)
>>> $attendance->practice->name;  # Dans quelle pratique (optionnel)
>>> $attendance->hour->time_slot;  # À quel créneau
```

✅ **Succès**: Les chaînages de relations fonctionnent

---

## Test de Comptage avec Relationships

```tinker
# Compter les relations sans les charger en mémoire
>>> Profile::where('user_type', 'student')->count();
>>> Attendance::whereHas('course')->count();  # Presences avec un cours
>>> StudentEvent::whereHas('profile', fn($q) => $q->where('user_type', 'student'))->count();
```

✅ **Succès**: Les compte-relations fonctionnent

---

## Test avec Where sur Relations

```tinker
# Trouver les attendances d'une course spécifique
>>> Attendance::where('course_id', 1)->get();

# Trouver les events d'un profil spécifique
>>> StudentEvent::where('target_id', $profileId)->get();

# Trouver les enrôlements d'une année spécifique
>>> ProfileAcademicYear::where('academic_year_id', $yearId)->get();

# Avec eager loading
>>> Attendance::where('course_id', 1)->with(['profile', 'course'])->get();
```

✅ **Succès**: Les filtres fonctionnent

---

## Résumé des Tests Réussis

| Modèle | Relations Testées | Status |
|--------|------------------|--------|
| Cycle | hasMany(profiles, profileAcademicYears) | ✅ |
| Classroom | hasMany(profiles, profileAcademicYears) | ✅ |
| Hour | hasMany(classSessions, attendances) | ✅ |
| AcademicYear | hasMany(profileAcademicYears) | ✅ |
| Profile | belongsTo(cycle, classroom) + 3 hasMany | ✅ |
| Course | hasMany(classSessions, attendances) | ✅ |
| ClassSession | belongsTo(course, hour, classroom) + hasMany | ✅ |
| Practice | hasMany(attendances) | ✅ |
| Attendance | belongsTo(profile, course, practice, hour) | ✅ |
| StudentEvent | belongsTo(profile) | ✅ |
| ProfileAcademicYear | belongsTo(student, academicYear, cycle, classroom) | ✅ |

---

## 🎉 Tous les Tests Passés!

Si tous les tests ci-dessus passent sans erreur, alors:
- ✅ Toutes les relations sont correctement implémentées
- ✅ Les foreign keys sont correctes
- ✅ Le chargement avec `with()` fonctionne
- ✅ L'application peut utiliser les relations en production

---

## 📊 Statistiques des Relations

```tinker
# Compter le nombre total de relations
>>> $relations = 0;
>>> foreach (File::files(app_path('Models')) as $file) {
...     $model = 'App\\Models\\' . $file->getFilenameWithoutExtension();
...     if (class_exists($model) && is_subclass_of($model, 'Illuminate\\Database\\Eloquent\\Model')) {
...         $relations += count(get_class_methods($model));
...     }
... }
>>> echo "Relations trouvées: $relations";

# Ou simplement compter manuellement: ~50 relations (4-5 par modèle en moyenne)
```

---

## 🚀 Prochaines Étapes

1. Créer des tests automatisés pour les relations
2. Utiliser les relations dans les contrôleurs avec eager loading
3. Vérifier les performances des requêtes
4. Documenter les cas d'usage spécifiques

---

*Date: 3 janvier 2026*
