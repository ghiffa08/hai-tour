# HaiPHP

HaiPHP is a lightweight, framework-agnostic, and strictly modular MVC framework for PHP, built from the ground up.

## Features
- **Modular MVC**: HMVC structure with self-contained modules.
- **Micro-Core**: Lightweight `App`, `Router`, `Controller`, `View`.
- **Middleware**: Pipeline pattern for request interception.
- **Zero-Dep**: No heavy dependencies, just native PHP.
- **Composer Ready**: PSR-4 autoloading.

## Getting Started

1. **Install**:
   Clone the repository.
   ```bash
   composer install
   ```

2. **Run**:
   ```bash
   php -S localhost:8000 -t public
   ```

3. **Visit**:
   Open `http://localhost:8000` to see the welcome page.

## Structure
- `src/Core`: Framework core files.
- `src/Modules`: User application modules.
