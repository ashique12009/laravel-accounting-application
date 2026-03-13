# Accounting Application

A complete [Laravel](https://laravel.com)-based Accounting Management System that provides facilities for journal entries, account management, and financial report generation.

## Features

### 1. Account Management
- Create accounts with account code and name
- Account types: Asset, Liability, Equity, Revenue, Expense
- Parent-child relationship support
- Ability to activate/deactivate accounts

### 2. Journal Entry
- Double-Entry Bookkeeping system
- Ensures equal amount of Debit and Credit for each entry
- Entry date, reference number, and description
- Transactional support (Database Transaction)
- Ability to edit and delete entries

### 3. Financial Reports

#### General Ledger
- View all transactions for a specific account
- Running balance is automatically calculated
- Opening balance is automatically calculated
- Date range filter support

#### Trial Balance
- View summary of Debit and Credit for all accounts
- Ensures total Debit and Credit are equal
- Date range filter support

#### Income Statement
- Revenue accounts
- Expense accounts
- Net Income is calculated
- Date range filter support

## Technology Stack

- **Framework**: Laravel 12
- **Database**: SQLite
- **Frontend**: Tailwind CSS, Alpine.js
- **Build Tool**: Vite
- **Testing**: Pest PHP

## Installation

### Requirements
- PHP 8.2+
- Composer
- Node.js & npm

### Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd accounting-application
   ```

2. **Install Composer dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Setup database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Run the server**
   ```bash
   php artisan serve
   npm run dev
   ```

8. **Access in browser**
   ```
   http://localhost:8000
   ```

## Database Structure

### Tables

- **accounts**: Account information (code, name, type, etc.)
- **journal_entries**: Journal entry header (date, reference number, description)
- **journal_entry_lines**: Journal entry lines (Debit, Credit)
- **fiscal_years**: Fiscal year information
- **users**: User accounts (login, password)

## Model Relationships

```
Account
  ├── parent() → Account (Self-referencing)
  └── journalEntryLines() → JournalEntryLine (1:Many)

JournalEntry
  └── lines() → JournalEntryLine (1:Many)

JournalEntryLine
  ├── journalEntry() → JournalEntry
  └── account() → Account
```

## URL Routes

### Account Management
- `GET /accounts` - View list of accounts
- `GET /accounts/create` - Create account form
- `POST /accounts` - Create account
- `GET /accounts/{id}/edit` - Edit account form
- `PATCH /accounts/{id}` - Update account
- `DELETE /accounts/{id}` - Delete account

### Journal Entry
- `GET /journal-entries` - View list of journal entries
- `GET /journal-entries/create` - Create entry form
- `POST /journal-entries` - Create entry
- `GET /journal-entries/{id}/edit` - Edit entry form
- `PATCH /journal-entries/{id}` - Update entry
- `DELETE /journal-entries/{id}` - Delete entry

### Reports
- `GET /reports/general-ledger` - General Ledger Report
- `GET /reports/trial-balance` - Trial Balance Report
- `GET /reports/income-statement` - Income Statement Report

## Running Tests

```bash
php artisan test
```

## License

This project is licensed under the MIT License.

## Few screenshots:
<img width="3024" height="1498" alt="Image" src="https://github.com/user-attachments/assets/0ad0959f-a024-473a-8035-b9efe59061f2" />

<img width="3024" height="3442" alt="Image" src="https://github.com/user-attachments/assets/cb11dc6c-1fd9-4f26-a43c-748f8ade19c8" />

<img width="3024" height="1498" alt="Image" src="https://github.com/user-attachments/assets/39e16129-6f70-4df5-828f-a726014b5be3" />

<img width="3024" height="1498" alt="Image" src="https://github.com/user-attachments/assets/5dc35e75-1097-4369-b600-84f9e41108d8" />

Reports:
<img width="3024" height="1498" alt="Image" src="https://github.com/user-attachments/assets/ddb96c81-548a-4c4b-abf1-b514df8d03f9" />

<img width="3024" height="1580" alt="Image" src="https://github.com/user-attachments/assets/ab90dfb4-f612-44ba-851c-57309fc19e7a" />

<img width="3024" height="1688" alt="Image" src="https://github.com/user-attachments/assets/ef7cc9e2-03cc-40c4-9b36-52ad75a1e6b9" />

<img width="3024" height="1976" alt="Image" src="https://github.com/user-attachments/assets/a2c45e0e-5c4a-43f5-a8a1-2c6427dbbdec" />