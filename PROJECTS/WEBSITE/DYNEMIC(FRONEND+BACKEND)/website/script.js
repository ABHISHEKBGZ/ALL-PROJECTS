#include <stdio.h>
const userDatabase = {};
        let isPasswordVisible = false;
        // Toggle visibility of password
        function togglePassword(id) {
            const input = document.getElementById(id);
            const toggleButton = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                toggleButton.textContent = 'Hide';
            } else {
                input.type = 'password';
                toggleButton.textContent = 'Show';
            }
        }

        // Show specific page
        function showPage(page) {
            document.getElementById('signin').style.display = 'none';
            document.getElementById('signup').style.display = 'none';
            document.getElementById('forgot-password').style.display = 'none';
            document.getElementById('landing').style.display = 'none';
            document.getElementById(page).style.display = 'block';
        }

        //Handle sign-in
        function signIn() {
          
            const name = document.getElementById('signin-name').value;
            const password = document.getElementById('signin-password').value;
                        if (name === userDatabase.name && password === userDatabase.password) {
                alert('Login successful!');
                document.getElementById('signin').style.display = 'none';
                document.getElementById('landing').style.display = 'block';
            } else {
                alert('Invalid UserName or password.');
            }
        }

        // Handle sign-up
        function signUp() {
            const name = document.getElementById('signup-name').value;
            const email = document.getElementById('signup-email').value;
            const password = document.getElementById('signup-password').value;
            if (name && email && password) {
              userDatabase.name= name;
              userDatabase.email= email;
                userDatabase.password = password;
                alert('Sign-up successful! You can now sign in.');
                showPage('signin');
                 document.getElementById('signupContainer').style.display = 'none';
                document.getElementById('loginContainer').style.display = 'block';
            } else {
                alert('Please fill all fields.');
            }
        }

        // Handle forgot password
        function forgotPassword() {
            const email = document.getElementById('forgot-email').value;
            if (email === userDatabase.email) {
                alert('Password reset instructions sent to your email.');
                showPage('signin');
            } else {
                alert('Please enter your email.');
            }
        }
    document.getElementById('logout').addEventListener('click', function() {
            document.getElementById('landing').style.display = 'none';
            document.getElementById('signin').style.display = 'block';
        });