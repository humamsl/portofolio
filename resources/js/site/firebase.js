import { getApp, getApps, initializeApp } from 'firebase/app'
import { getAuth, GoogleAuthProvider, signInWithPopup, signOut } from 'firebase/auth'
import { getFirestore } from 'firebase/firestore'

// Konfigurasi berasal dari Admin Dashboard → Pengaturan → Kontak & Chat.
export function createFirebase(config) {
  const app = getApps().length ? getApp() : initializeApp(config)
  const auth = getAuth(app)
  const provider = new GoogleAuthProvider()

  return {
    auth,
    db: getFirestore(app),
    loginWithGoogle: () =>
      signInWithPopup(auth, provider).catch((error) => console.error('Login gagal:', error.code)),
    logout: () => signOut(auth),
  }
}
