function login() {
    alert("Login functionality not implemented in this example.");
}

function register() {
    alert("Registration functionality not implemented in this example.");
}

function forgotPassword() {
    alert("Forgot Password functionality not implemented in this example.");
}
let db;

// Initialize IndexedDB
function initDB() {
    const request = indexedDB.open("UserDB", 1);

    request.onupgradeneeded = (event) => {
        db = event.target.result;
        const store = db.createObjectStore("users", { keyPath: "username" });
    };

    request.onsuccess = (event) => {
        db = event.target.result;
    };

    request.onerror = () => {
        console.error("Database failed to open.");
    };
}

initDB();

// Handle Registration
function register() {
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (!username || !password) {
        alert("All fields are required!");
        return;
    }

    const transaction = db.transaction(["users"], "readwrite");
    const store = transaction.objectStore("users");

    const request = store.add({ username, password });

    request.onsuccess = () => {
        alert("Registration successful!");
        window.location.href = "index.html"; // Redirect to Login
    };

    request.onerror = () => {
        alert("Username already exists!");
    };
}

// Handle Login
function login() {
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    const transaction = db.transaction(["users"], "readonly");
    const store = transaction.objectStore("users");

    const request = store.get(username);

request.onsuccess = () => {
       const user = request.result;

       if (user && user.password === password) {
          alert("Login successful!");
       setTimeout(() => {
                window.location.href = "b.html"; // Redirect to home page
            }, 1000);
           // request.onsuccess = function () {
        //const user = request.result;
       // if (user && user.password === password) {
      //      message.style.color = "green";
          //  message.textContent = "Login successful!";
       //     setTimeout(() => {
             //   window.location.href = "home.html"; // Redirect to home page
          //  }, 1000);
        
            // Redirect to home page or dashboard
         }else {
            alert("Invalid username or password!");
        }
    };

    request.onerror = () => {
        alert("An error occurred!");
    };
    
}

// Handle Forgot Password
function forgotPassword() {
    const username = document.getElementById("username").value;

    const transaction = db.transaction(["users"], "readonly");
    const store = transaction.objectStore("users");

    const request = store.get(username);

    request.onsuccess = () => {
        const user = request.result;

        if (user) {
            alert(`Your password is: ${user.password}`);
        } else {
            alert("User not found!");
        }
    };

    request.onerror = () => {
        alert("An error occurred!");
    };
}












//function login() {
   // alert("Login functionality not implemented in this example.");
//}

//function register() {
//    alert("Registration functionality not implemented in this example.");
//}

//function forgotPassword() {
    //alert("Forgot Password functionality not implemented in this example.");
//}
//let db;

// Initialize IndexedDB
//function initDB() {
   // const request = indexedDB.open("UserDB", 1);

   // request.onupgradeneeded = (event) => {
      //  db = event.target.result;
 //    const store = db.createObjectStore("users", { keyPath: "username" });
  //  };

   // request.onsuccess = (event) => {
   //     db = event.target.result;
   // };

  //  request.onerror = () => {
  //      console.error("Database failed to open.");
  //  };
//}

//initDB();
//
//

//function register() {
    //const username = document.getElementById("username").value;
//    const password = document.getElementById("password").value;

  //  if (!username || !password) {
        //alert("All fields are required!");
     //   return;
  //  }

  //  const transaction = db.transaction(["users"], "readwrite");
   // const store = transaction.objectStore("users");

   // const request = store.add({ username, password });

   // request.onsuccess = () => {
      //  alert("Registration successful!");
     //   window.location.href = "index.html"; // Redirect to Login
   // };

   // request.onerror = () => {
     //   alert("Username already exists!");
  //  };
//}


//alert("heiil");
  
//if( password==="123" && username==="Ayush"){
 //alert("registration success");
 //setTimeout(() =>{
 //window.location.href="index.html";
// },10);
//}
//if(password&&username){
  //alert("Invalid Detail");
//}
//if(password===""&&username===""){
//alert(" ENTER YOUR DETAIL");
//}

//
// Handle Login
//function login() {
    //const username = document.getElementById("username").value;
  //  const password = document.getElementById("password").value;

  //  const transaction = db.transaction(["users"], "readonly");
  //  const store = transaction.objectStore("users");

   // const request = store.get(username);

//request.onsuccess = () => {
     //  const user = request.result;

      // if (user && user.password === password) {
      //    alert("Login successful!");
       //setTimeout(() => {
             //   window.location.href = "b.html"; // Redirect to home page
        //    }, 10);
           // request.onsuccess = function () {
        //const user = request.result;
       // if (user && user.password === password) {
      //      message.style.color = "green";
          //  message.textContent = "Login successful!";
       //     setTimeout(() => {
             //   window.location.href = "home.html"; // Redirect to home page
          //  }, 1000);
        
            // Redirect to home page or dashboard
 //        }else {
  //          alert("Invalid username or password!");
//        }
//    };

//    request.onerror = () => {
     //   alert("An error occurred!");
 //   };
    
//}

// Handle Forgot Password
//function forget() {
  //  const username = document.getElementById("username").value;

  //  const transaction = db.transaction(["users"], "readonly");
  //  const store = transaction.objectStore("users");

   // const request = store.get(username);

  //  request.onsuccess = () => {
      //  const user = request.result;

     //   if (user) {
            //alert(`Your password is: ${user.password}`);
      //  } else {
            //alert("User not found!");
     //   }
  //  };

    //request.onerror = () => {
     //   alert("An error occurred!");
   // };
//}
//function buy() {
  //setTimeout(() => {
   //window.location.href = "buy.html"; }, 10);
//  alert("hello");
//}