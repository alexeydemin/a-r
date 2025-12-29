# Тестовое задание компании Americor на должность «PHP developer»

Решение вашего задания мы нигде не сможем использовать, у нас эта проблема уже решена. 

Дана часть кода из проекта - история работы с клиентами. Учтите, что проект и объем данных будут расти, количество типов событий и объектов увеличиваться. 150+ типов событий, рост около 2 типов событий в месяц. 30+ объектов.

**Вариант 1. Рефакторинг кода**

1. Импортируйте код в свой git-репозиторий (не делайте fork).
2. В отдельной ветке проведите рефакторинг вывода ленты истории и экспорта данных.
3. Сделайте pull request из ветки в master (вашего репозитория). В описании pull request:
    - Приведите список изменений.
    - Для каждого изменения опишите, для чего было сделано.
4. Пришлите нам ссылку на pull request.

**Вариант 2. Ревью кода**

1. Укажите места в коде которые требуют улучшений (ссылкой на код).
2. Опишите проблему, почему это проблема и как её нужно решить.
3. Пришлите нам результаты в PDF файле.

**При рассмотрении решения хотим увидеть:**

1. Понимание ООП.
2. Умение применять паттерны проектирования.
3. Умение разделять код.
5. Какие проблемы вы считаете первостепенными.
6. Насколько ваш подход будет удобен в поддержке и развитии.
7. Решение проблемы с экспортом в случае больших данных.

---

## Project Setup

```bash
docker compose up -d
docker compose run --rm -u 0 php composer install
docker compose run --rm -u 0 php ./yii migrate --interactive=0
```

Open http://localhost:8000

## Refactoring Summary

### Feed (History List)
- Safe filtering by `customer_id`, `user_id`, `event`
- Pagination with default limit (20 records)
- Filter form in UI with Pjax support
- XSS protection via `Html::encode()`
- Null-checks for relations to prevent PHP notices

### Export
- Streaming CSV with batch processing (1000 records per batch)
- Memory complexity O(batch_size) instead of O(n)
- No `memory_limit` hacks needed
- Clean service layer (`CsvExportService`)

### Architecture
- `HistorySearch` — query building and filtering
- `CsvExportService` — streaming export logic
- `HistoryListHelper` — display formatting
- Removed `$_POST` mutation hack from old Export widget

