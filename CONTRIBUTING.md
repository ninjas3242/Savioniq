# Contributing Guidelines

Thank you for considering contributing to this Laravel project! Please follow these guidelines to ensure smooth collaboration.

## 🔄 Development Workflow

### Branch Naming Convention
- `feature/feature-name` - New features
- `bugfix/issue-description` - Bug fixes
- `hotfix/critical-fix` - Critical production fixes
- `refactor/component-name` - Code refactoring

### Commit Message Format
```
type(scope): description

[optional body]

[optional footer]
```

Types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`

Example:
```
feat(auth): add user registration endpoint

- Add validation for user input
- Implement email verification
- Add unit tests for registration flow

Closes #123
```

## 📝 Code Standards

### PHP Standards
- Follow PSR-12 coding standards
- Use Laravel Pint for code formatting: `./vendor/bin/pint`
- Write PHPDoc comments for all methods
- Use type hints for parameters and return types

### Database
- Use descriptive migration names
- Always add rollback methods in migrations
- Use seeders for test data
- Follow Laravel naming conventions for tables and columns

### Testing
- Write tests for all new features
- Maintain minimum 80% code coverage
- Use meaningful test method names
- Group related tests in test classes

## 🔍 Code Review Process

1. **Self Review**: Review your own code before creating PR
2. **Automated Checks**: Ensure all CI checks pass
3. **Peer Review**: At least one team member must approve
4. **Testing**: Verify all tests pass locally and in CI

## 📋 Pull Request Checklist

- [ ] Code follows project standards
- [ ] Tests are written and passing
- [ ] Documentation is updated
- [ ] No breaking changes (or properly documented)
- [ ] Commit messages follow convention
- [ ] Branch is up to date with main

## 🚀 Getting Started

1. Fork the repository
2. Clone your fork: `git clone <your-fork-url>`
3. Create feature branch: `git checkout -b feature/your-feature`
4. Install dependencies: `composer install`
5. Copy environment: `cp .env.example .env`
6. Generate key: `php artisan key:generate`
7. Run migrations: `php artisan migrate`

## 🧪 Running Tests

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test
php artisan test --filter=UserTest
```

## 📊 Code Quality Tools

```bash
# Format code
./vendor/bin/pint

# Static analysis
./vendor/bin/phpstan analyse

# Run all quality checks
composer check-code
```

## 🐛 Reporting Issues

When reporting issues, please include:
- Laravel version
- PHP version
- Steps to reproduce
- Expected vs actual behavior
- Error messages/logs
- Environment details

## 💡 Feature Requests

For new features:
- Check existing issues first
- Provide clear use case
- Consider backward compatibility
- Discuss implementation approach

## 📞 Getting Help

- Check documentation first
- Search existing issues
- Ask in team chat
- Create detailed issue if needed