import '../domain/auth_repository.dart';
import 'auth_service.dart';

class AuthRepositoryImpl implements AuthRepository {
  final AuthService _authService;

  AuthRepositoryImpl(this._authService);

  @override
  Future<void> login(String email, String password) async {
    if (email.isEmpty || password.isEmpty) {
      throw Exception('Email and password cannot be empty');
    }

    await _authService.signInWithEmailAndPassword(
      email: email,
      password: password,
    );
  }

  @override
  Future<void> register(String email, String password) async {
    if (email.isEmpty || password.isEmpty) {
      throw Exception('Email and password cannot be empty');
    }

    await _authService.registerWithEmailAndPassword(
      email: email,
      password: password,
    );
  }

  @override
  Future<void> loginWithGoogle() async {
    await _authService.signInWithGoogle();
  }

  @override
  Future<void> logout() async {
    await _authService.signOut();
  }

  @override
  Future<void> sendPasswordReset(String email) async {
    if (email.isEmpty) {
      throw Exception('Email cannot be empty');
    }

    await _authService.sendPasswordResetEmail(email);
  }

  @override
  String? getCurrentUserEmail() {
    return _authService.currentUser?.email;
  }

  @override
  bool isAuthenticated() {
    return _authService.currentUser != null;
  }
}
