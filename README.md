# Secure Screening Services - Tech Test

# Commands

Commands are set up to generate tickets dummy data every minute via app/Console/Commands/GenerateTicketsCommand.php

Ticket statuses are updated via app/Console/Commands/ProcessTicketsCommand.php

# API Endpoints

Raw API endpoints can be found at the below URLs:

/api/tickets/open
/api/tickets/closed
/api/users/{USER_EMAIL_ADDRESS}/tickets
/api/stats

On page data via the below URLs:

/tickets/open
/tickets/closed
/user/{USER_EMAIL_ADDRESS}/tickets
/stats

# Frontend

Main React based ticket list is on the root url/homepage.

User ticket view with email search functionality can be found at /user_ticket_search

# Testing

```bash
composer test:unit
```

```bash
./vendor/bin/pest
```

```bash
./vendor/bin/pint
```

```bash
./vendor/bin/phpstan
```
