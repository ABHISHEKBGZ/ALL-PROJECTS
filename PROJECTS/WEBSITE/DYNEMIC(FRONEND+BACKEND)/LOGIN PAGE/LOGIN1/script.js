const products = [
    { id: 1, name: 'Apple iPhone 13', price: '$799', image: 'https://via.placeholder.com/200x250?text=Product+1' },
    { id: 2, name: 'Samsung Galaxy S21', price: '$699', image: 'https://via.placeholder.com/200x250?text=Product+2' },
    { id: 3, name: 'Sony WH-1000XM4', price: '$349', image: 'https://via.placeholder.com/200x250?text=Product+3' },
    { id: 4, name: 'Apple MacBook Pro', price: '$1299', image: 'https://via.placeholder.com/200x250?text=Product+4' },
    { id: 5, name: 'Nintendo Switch', price: '$299', image: 'https://via.placeholder.com/200x250?text=Product+5' },
    { id: 6, name: 'GoPro Hero 10', price: '$399', image: 'https://via.placeholder.com/200x250?text=Product+6' },
    { id: 7, name: 'Samsung 4K TV', price: '$599', image: 'https://via.placeholder.com/200x250?text=Product+7' },
    { id: 8, name: 'Dell XPS 13', price: '$999', image: 'https://via.placeholder.com/200x250?text=Product+8' }
];

// Cart array to hold added products
let cart = [];

// Display products dynamically in the product list
const productList = document.querySelector('.product-list');
products.forEach(product => {
    const productCard = document.createElement('div');
    productCard.classList.add('product-card');
    productCard.innerHTML = `
        <img src="${product.image}" alt="${product.name}">
        <h3>${product.name}</h3>
        <p>${product.price}</p>
        <button data-id="${product.id}">Add to Cart</button>
    `;
    productList.appendChild(productCard);
});

// Handle adding products to the cart
document.querySelectorAll('.product-card button').forEach(button => {
    button.addEventListener('click', (e) => {
        const productId = e.target.getAttribute('data-id');
        const product = products.find(p => p.id == productId);
        cart.push(product);
        updateCartCount();
    });
});

// Update cart item count displayed in the header
function updateCartCount() {
    document.getElementById('cart-count').textContent = cart.length;
}

// Open the cart modal and display cart items
document.getElementById('cart-button').addEventListener('click', () => {
    const cartModal = document.getElementById('cart-modal');
    const cartItemsList = document.getElementById('cart-items');
    
    // Clear previous cart items
    cartItemsList.innerHTML = '';
    
    // Add each item in the cart to the cart modal
    if (cart.length === 0) {
        cartItemsList.innerHTML = '<li>Your cart is empty</li>';
    } else {
        cart.forEach(item => {
            const listItem = document.createElement('li');
            listItem.textContent = `${item.name} - ${item.price}`;
            cartItemsList.appendChild(listItem);
        });
    }

    cartModal.style.display = 'flex';
});

// Close the cart modal
document.getElementById('close-cart').addEventListener('click', () => {
    document.getElementById('cart-modal').style.display = 'none';
});

// Close cart modal if clicking outside the modal content
document.getElementById('cart-modal').addEventListener('click', (e) => {
    if (e.target === document.getElementById('cart-modal')) {
        document.getElementById('cart-modal').style.display = 'none';
    }
});
//Login page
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