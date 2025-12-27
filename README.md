# Privé by Fennacs

A premium private sales Flutter application built with clean architecture.

## Features

- **Firebase Authentication**:
  - Email/password registration and login
  - Google Sign-In integration
  - Password reset functionality
  - Session persistence
  - Protected routes
- **Private Sales**: Browse exclusive sales with countdown timers
- **Product Details**: View detailed product information with pricing
- **Shopping Cart**: Manage cart items with quantity controls
- **Account Management**: User profile and preferences
- **Settings**: App configuration and notifications

## Architecture

This project follows **Clean Architecture** with a **Feature-Based** structure:

```
lib/
├── core/               # Shared resources
│   ├── network/       # API client and interceptors
│   ├── router/        # Navigation configuration
│   ├── theme/         # App theme
│   └── widgets/       # Reusable widgets
│
└── features/          # Feature modules
    ├── auth/          # Authentication
    ├── sales/         # Private sales
    ├── product/       # Product details
    ├── cart/          # Shopping cart
    ├── account/       # User account
    ├── settings/      # App settings
    ├── viewed/        # Recently viewed
    └── more/          # Additional features
```

Each feature follows the same structure:
- **data**: Repositories and providers
- **domain**: Models and business logic
- **presentation**: UI screens and widgets

## Technologies

- **Authentication**: Firebase Auth with Google Sign-In
- **State Management**: Riverpod
- **Navigation**: GoRouter with route guards
- **Networking**: Dio with interceptors
- **UI**: Material Design 3

## Firebase Setup

### Prerequisites

1. Create a Firebase project at [Firebase Console](https://console.firebase.google.com/)
2. Enable Authentication methods:
   - Email/Password
   - Google Sign-In

### Configuration Files

Replace the placeholder Firebase configuration files with your actual project credentials:

#### Android
- `android/app/google-services.json`
- Update `applicationId` in `android/app/build.gradle`

#### iOS
- `ios/Runner/GoogleService-Info.plist`
- Update bundle identifier in Xcode

#### Flutter
- Update `lib/firebase_options.dart` with your project credentials
- Or run: `flutterfire configure`

### Google Sign-In Setup

#### Android
1. Add SHA-1 fingerprint to Firebase Console
2. Download updated `google-services.json`

#### iOS
1. Add URL scheme to Info.plist (done automatically)
2. Configure OAuth client ID in Firebase Console

## Getting Started

```bash
# Install dependencies
flutter pub get

# Run the app
flutter run
```

## Authentication

- **Register**: Create a new account with email and password
- **Login**: Sign in with existing credentials
- **Google Sign-In**: One-tap authentication with Google account
- **Password Reset**: Request password reset email
