
/* FoodieRest - customer.js */


/* ---------- Menu page: AJAX Live Search ---------- */

let selectedCategory = "All";
let searchRequestNumber = 0;

// Choose food category
function chooseCategory(name, link) {
    selectedCategory = name;

    let links = document.querySelectorAll("#categoryList a");

    for (let i = 0; i < links.length; i++) {
        links[i].className = "";
    }

    link.className = "active";

    showFoods();
}

// Escape HTML characters
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, function(char) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[char];
    });
}

// AJAX Live Search
async function showFoods() {

    let keyword = document.getElementById("search").value.trim();
    let foodList = document.getElementById("foodList");
    let menuTitle = document.getElementById("menuTitle");

    let currentRequest = ++searchRequestNumber;

    foodList.innerHTML = "<p>Loading...</p>";

    try {

        let params = new URLSearchParams({
            keyword: keyword,
            category: selectedCategory
        });

        let response = await fetch("search-food.php?" + params.toString());

        if (!response.ok) {
            throw new Error("Server error");
        }

        let foods = await response.json();

        if (currentRequest !== searchRequestNumber) {
            return;
        }

        if (!Array.isArray(foods)) {
            throw new Error("Invalid response");
        }

        menuTitle.textContent = selectedCategory + " (" + foods.length + ")";

        if (foods.length === 0) {
            foodList.innerHTML =
                '<p class="empty-text">No food found. Try another name or category.</p>';
            return;
        }

        let html = "";

        foods.forEach(function(food) {

            html += `
                <div class="food-card">

                    <img src="images/${encodeURIComponent(food.image ?? "")}"
                         alt="${escapeHTML(food.food_name)}">

                    <div class="food-info">

                        <h3>${escapeHTML(food.food_name)}</h3>

                        <p class="desc">
                            ${escapeHTML(food.description)}
                        </p>

                        <div class="food-bottom">

                            <span class="price">
                                Tk ${escapeHTML(food.price)}
                            </span>

                            <form method="post" action="customer-menu.php">

                                <input type="hidden"
                                       name="food_id"
                                       value="${escapeHTML(food.id)}">

                                <button type="submit"
                                        class="btn btn-primary btn-small">
                                    Add to Cart
                                </button>

                            </form>

                        </div>
                    </div>
                </div>
            `;
        });

        foodList.innerHTML = html;

    } catch (error) {

        if (currentRequest !== searchRequestNumber) {
            return;
        }

        foodList.innerHTML =
            '<p class="empty-text">Unable to load food items. Please try again.</p>';

        console.error("AJAX Error:", error);
    }
}


/* ---------- Cart page ---------- */

function checkCart(itemCount) {

    if (itemCount == 0) {
        alert("Your cart is empty. Add some food first.");
        return false;
    }

    return confirm("Place this order?");
}
