#!/bin/bash
cd /Users/alexeydemin/personal/acor

# Create branch if not exists
git checkout alexey-refactoring 2>/dev/null || git checkout -b alexey-refactoring

# Configure git
git config user.email "alexey@test.com"
git config user.name "Alexey Demin"

# Stage all changes
git add -A

# Show status
echo "=== GIT STATUS ==="
git status

# Commit all changes
echo "=== COMMITTING ==="
git commit -m "Refactoring: Strategy pattern for history events + streaming CSV export

Changes:
1. Add Handler interface and abstract base class (Strategy pattern)
2. Add concrete handlers: Task, SMS, Call, Fax, CustomerStatus
3. Add HistoryEventRegistry as Factory for handler resolution
4. Simplify _item.php view from 105 to 21 lines
5. Add HistoryExportService for streaming CSV export (solves memory issues)
6. Update SiteController with streaming export for large datasets
7. Deprecate HistoryListHelper (backward compatible)

Benefits:
- Adding new event type = 1 new handler class (Open/Closed principle)
- Export 1M+ records without memory overflow
- Each handler is testable in isolation
- Clear separation of concerns
"

echo "=== GIT LOG ==="
git log --oneline -5

