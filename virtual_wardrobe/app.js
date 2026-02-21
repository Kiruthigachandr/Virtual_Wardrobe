<script type="module">
  // Import Firestore and Auth separately
  import { getFirestore, collection, addDoc, getDocs, doc, updateDoc, deleteDoc } 
    from "https://www.gstatic.com/firebasejs/12.3.0/firebase-firestore.js";
  import { getAuth, createUserWithEmailAndPassword, signInWithEmailAndPassword } 
    from "https://www.gstatic.com/firebasejs/12.3.0/firebase-auth.js";

  // Get Firestore and Auth instances
  const db = getFirestore(app);
  const auth = getAuth(app);

  // Example: Add a document to the wardrobe collection
  async function addItem(name, type, color, imageURL) {
    await addDoc(collection(db, "wardrobe"), { name, type, color, imageURL });
    console.log("Item added!");
  }

  // Example: Sign in user (email/password can be anything, just for auth)
  async function signIn(email, password) {
    await signInWithEmailAndPassword(auth, email, password);
    console.log("Signed in!");
  }

</script>
