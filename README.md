# Fashion4U

I built Fashion4U in 2018 as my final project in the Software Associate Engineering program at the National School for Practical Engineers, on the Technion campus in Haifa, Israel.

Fashion4U is a fictional online clothing store. What excited me most about building it was seeing the same shop from two sides. As a customer, I could choose a tracksuit, pick my size and color, and place an order. Then I could sign in as the store manager, find that same order, and start preparing it. That link between the storefront and the work behind it was my favorite part of the project.

## Three kinds of users

- **Guests** can browse the men's, women's, and children's collections and filter them by category.
- **Registered customers** can fill a shopping cart, place orders, and follow the status of their orders.
- **The store manager** handles orders, products, stock, prices, and reports behind the scenes.

## A shopping trip through Fashion4U

In my final presentation, I started as a guest browsing the collections. When I tried to add an item to my cart, the site asked me to sign in or create an account. I signed in, picked a tracksuit and a pair of pajamas, and chose a size and color for each.

The cart shows prices before VAT and says so clearly. At checkout, I could choose store pickup, registered mail, or home delivery by courier. I chose registered mail, then reviewed the merchandise subtotal, shipping fee, VAT, and final total before placing the order. A few seconds later, the new order appeared in my order history, and a confirmation email with the same details arrived in my inbox.

Then I switched to the manager's account. In my store, staff contact each customer to confirm the items and collect payment details. After that, the manager updates the order to show it is being packed. Once the order is shipped or picked up, the manager marks it as fulfilled, and it leaves the active orders list.

## How the manager shapes the storefront

- **Stock by size and color.** A detail I especially enjoyed demonstrating was a test sweater. I created it with zero stock, so customers saw it marked *out of stock*. When I added two gray sweaters in size Medium, the label changed to *in stock*, and gray Medium became available to select. The store only offers the size and color combinations it actually has.
- **Seasonal sales and VAT.** During the demo, I turned on a 70% end-of-season discount. Prices across the store changed, and a banner appeared on the homepage to announce the sale. I could also change the VAT rate and watch every displayed price recalculate.
- **Product removal.** When I took the test sweater off the shelves, a customer looking for it saw a message saying it had been removed and inviting them to browse other products.
- **Reports.** The manager can view a stock report showing what is in stock, the best-selling product, and items that have sold out and need restocking. There is also a report of all orders for a selected customer, in a detailed or summary view.

## Technology stack

| Part of the project | Technologies I used |
| --- | --- |
| Page structure and styling | HTML5, CSS, and Bootstrap |
| Client-side interactions | JavaScript and jQuery |
| Server-side application logic | PHP |
| Database | MySQL |

## Author

**Aviad London** · [LinkedIn](https://www.linkedin.com/in/aviad-london) · aviad.london@gmail.com
