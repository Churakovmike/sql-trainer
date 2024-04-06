запросы и таблицы на тему больницы

таблицы
patients - пациенты
patients_medical_history - история болезни
hospital_ward - палаты
doctors - врачи

patients: id | name | birth_date | gender | 
patients_medical_history: id | patient_id | doctor_id | hospital_ward_id | started_at | discharged_at | 
doctors: id | name | specialization_id
specializations: id | name
hospital_ward: id | number | max_space_count |
doctors_schedules: id | star
doctors_vacations: id | doctor_id | started_at | ended_at


1. Найти имена всех врачей в отпуске с начала по конец июня 2024.
2. ++++++++++++++ Вывести имена врачей, которые никогда не ходили в отпуск.
3. Вывести имена врачей и количество их не выписавшихся пациентов.
4. Получить имя пациента с самым большим количеством госпитализаций.
5. Получить список врачей, которым не назначались пациенты.
6. Посчитать количество свободных мест в палатах на 20 октября 2024 года.
7. 


ps: у таски прикол с таймстампом, нужна предварительная обработка
select DATE(birth_date, 'unixepoch') as birth_date from patients;

select id, name, gender, DATE(birth_date, 'unixepoch') as birth from patients
where birth > '2002-06-03';
