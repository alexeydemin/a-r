# History List Widget - Architecture Documentation

## Overview

The History List widget displays and exports customer activity history. It's designed to handle:
- 150+ event types with ~2 new types added monthly
- 30+ object types
- Large datasets (streaming export for millions of records)

## Design Patterns Used

### 1. Strategy Pattern (Event Handlers)

Each event type group has a dedicated handler implementing `HistoryEventHandlerInterface`:

```
HistoryEventHandlerInterface
├── AbstractHistoryEventHandler (Template Method)
│   ├── TaskEventHandler
│   ├── SmsEventHandler
│   ├── CallEventHandler
│   ├── FaxEventHandler
│   ├── CustomerStatusChangeHandler
│   └── DefaultEventHandler (fallback)
```

**Benefits:**
- Open/Closed Principle: Add new event types without modifying existing code
- Single Responsibility: Each handler knows only about its events
- Testability: Handlers can be unit tested in isolation

### 2. Registry/Factory Pattern (HistoryEventRegistry)

Central point for handler management:
- Finds appropriate handler for each event
- Caches handler lookups for performance
- Supports DI container configuration

### 3. Template Method Pattern (AbstractHistoryEventHandler)

Base class provides:
- Common helper methods (`getUsername`, `safeGet`, `deletedPlaceholder`)
- Standard data builders (`buildViewData`, `buildExportData`)
- Default template selection

### 4. Strategy for Export Writers (ExportWriterInterface)

Separates output format from export logic:

```
ExportWriterInterface
├── HttpCsvWriter (streaming to browser)
├── FileCsvWriter (to disk for background jobs)
└── [Custom writers as needed]
```

## Adding New Event Types

1. **Single Event**: Add to existing handler
   ```php
   protected function getSupportedEvents(): array
   {
       return [
           HistoryEventType::TASK_CREATED,
           HistoryEventType::TASK_UPDATED,
           HistoryEventType::TASK_NEW_TYPE, // Add here
       ];
   }
   ```

2. **New Event Group**: Create new handler
   ```php
   class NewObjectEventHandler extends AbstractHistoryEventHandler
   {
       protected function getSupportedEvents(): array
       {
           return HistoryEventType::newObjectEvents();
       }
       
       // Implement getViewData() and getExportData()
   }
   ```

3. **Register handler** in `HandlerConfig::getDefaultHandlers()`

## File Structure

```
widgets/HistoryList/
├── HistoryList.php          # Main widget
├── dto/                     # Data Transfer Objects
│   ├── HistoryViewData.php
│   └── HistoryExportData.php
├── enums/
│   └── HistoryEventType.php # Type-safe event constants
├── handlers/
│   ├── HistoryEventHandlerInterface.php
│   ├── AbstractHistoryEventHandler.php
│   ├── HandlerConfig.php    # Configuration
│   ├── HistoryEventRegistry.php
│   └── [*EventHandler.php]  # Concrete handlers
├── helpers/
│   └── HistoryListHelper.php (deprecated)
├── services/
│   ├── ExportWriterInterface.php
│   ├── HttpCsvWriter.php
│   ├── FileCsvWriter.php
│   └── HistoryExportService.php
└── views/
    ├── main.php
    ├── _item.php
    ├── _item_common.php
    └── _item_statuses_change.php
```

## Large Data Export

Problem: Exporting millions of records causes memory overflow.

Solution:
1. **Streaming output** - write directly to php://output
2. **Batch processing** - fetch 1000 records at a time
3. **Periodic flushing** - free output buffer regularly

```php
$service = new HistoryExportService($registry);
$service->exportToCsv($query, 'export.csv');
// Memory usage stays constant regardless of dataset size
```

## Testing

Handlers can be tested independently:

```php
$handler = new TaskEventHandler();

// Test supports()
$this->assertTrue($handler->supports($taskHistory));
$this->assertFalse($handler->supports($callHistory));

// Test getViewData()
$data = $handler->getViewData($taskHistory);
$this->assertArrayHasKey('body', $data);
```

Export service with FileCsvWriter:

```php
$writer = new FileCsvWriter('/tmp');
$service = new HistoryExportService($registry, $writer);
$service->exportToCsv($query, 'test.csv');

$content = file_get_contents($writer->getFilePath());
$this->assertStringContainsString('Date,User', $content);
```

