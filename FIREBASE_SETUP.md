# Firebase Authentication Setup Guide

## Overview

This application uses Firebase Authentication with the following features:
- Email/Password registration and login
- Google Sign-In
- Password reset via email
- Automatic session persistence
- Route protection

## Implementation Details

### 1. Dependencies

Added to `pubspec.yaml`:
```yaml
firebase_core: ^2.24.2
firebase_auth: ^4.16.0
google_sign_in: ^6.2.1
```

### 2. Architecture

The Firebase implementation follows clean architecture:

```
features/auth/
├── data/
│   ├── auth_service.dart          # Firebase wrapper
│   ├── auth_repository_impl.dart  # Repository implementation
│   └── auth_provider.dart         # Riverpod providers
├── domain/
│   ├── auth_repository.dart       # Repository interface
│   └── auth_state.dart           # Auth state model
└── presentation/
    └── login_screen.dart         # Login/Register UI
```

### 3. Key Components

#### AuthService (`auth_service.dart`)
- Wraps FirebaseAuth functionality
- Handles Google Sign-In
- Provides error handling with user-friendly messages
- Methods:
  - `signInWithEmailAndPassword()`
  - `registerWithEmailAndPassword()`
  - `signInWithGoogle()`
  - `signOut()`
  - `sendPasswordResetEmail()`

#### AuthRepository (`auth_repository_impl.dart`)
- Implements business logic
- Validates inputs
- Delegates to AuthService

#### AuthProvider (`auth_provider.dart`)
- Manages auth state with Riverpod
- Listens to Firebase auth state changes
- Provides auth methods to UI
- Initializes auth state on app start

### 4. Firebase Configuration

#### Android Setup

1. **gradle files**:
   - Root: `android/build.gradle` - Added Google Services plugin
   - App: `android/app/build.gradle` - Added Firebase dependencies

2. **google-services.json**:
   - Location: `android/app/google-services.json`
   - Replace with your project file

3. **SHA-1 Fingerprint**:
   ```bash
   # Debug
   keytool -list -v -keystore ~/.android/debug.keystore -alias androiddebugkey -storepass android -keypass android

   # Release
   keytool -list -v -keystore /path/to/your-release-key.keystore -alias your-key-alias
   ```

#### iOS Setup

1. **GoogleService-Info.plist**:
   - Location: `ios/Runner/GoogleService-Info.plist`
   - Replace with your project file

2. **Info.plist** (already configured):
   - URL scheme for Google Sign-In
   - Required permissions

### 5. Security Features

- **Route Protection**: GoRouter redirects unauthenticated users
- **Error Handling**: Comprehensive Firebase error mapping
- **Input Validation**: Email and password validation
- **Session Persistence**: Automatic via Firebase

### 6. User Flow

1. **Registration**:
   - User enters email and password
   - Click "Sign Up"
   - Account created in Firebase
   - Auto-login after registration

2. **Login**:
   - User enters credentials
   - Click "Login"
   - Firebase validates credentials
   - Redirect to home on success

3. **Google Sign-In**:
   - Click "Continue with Google"
   - Select Google account
   - Auto-create/login Firebase account
   - Redirect to home

4. **Password Reset**:
   - Enter email
   - Click "Forgot Password?"
   - Receive reset email
   - Follow link to reset

### 7. Testing

Replace placeholder credentials in:
- `android/app/google-services.json`
- `ios/Runner/GoogleService-Info.plist`
- `lib/firebase_options.dart`

Or use Firebase CLI:
```bash
flutterfire configure
```

## Firebase Console Setup

1. Create project at [Firebase Console](https://console.firebase.google.com/)
2. Enable Authentication:
   - Go to Authentication > Sign-in method
   - Enable Email/Password
   - Enable Google
3. Add app (Android/iOS)
4. Download config files
5. Add SHA-1 fingerprint (Android)
6. Configure OAuth consent screen (Google Sign-In)

## Troubleshooting

### Google Sign-In not working (Android)
- Verify SHA-1 fingerprint added to Firebase
- Check package name matches
- Download updated google-services.json

### Google Sign-In not working (iOS)
- Verify bundle ID matches
- Check GoogleService-Info.plist is correct
- Ensure URL scheme is configured

### Email/Password errors
- Check Firebase Authentication is enabled
- Verify email format
- Password must be 6+ characters

## Production Checklist

- [ ] Replace all placeholder Firebase credentials
- [ ] Configure proper OAuth consent screen
- [ ] Set up email templates in Firebase
- [ ] Add production SHA-1 fingerprint
- [ ] Configure email verification (optional)
- [ ] Set up Firebase App Check (recommended)
- [ ] Enable Firebase Analytics (optional)
- [ ] Configure proper error tracking
