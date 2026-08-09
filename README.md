# RukkyHub SDK

Official client libraries for the [RukkyHub API](https://rukkyhub.com). All SDKs talk to a single endpoint (`POST /api/v1`) using the `X-API-KEY` header and an `action`-based request pattern.

| Language | Install (registry) | Install (from this repo) | Docs |
| --- | --- | --- | --- |
| PHP | `composer require rukkyhub/php` | see [PHP](#php) | [PHP](#php) |
| JavaScript | `npm install rukkyhub-js` | `npm install github:xat43/Rukkyhub_sdk_repo` | [JavaScript](#javascript) |
| Python | `pip install rukkyhub-sdk` | `pip install git+https://github.com/xat43/Rukkyhub_sdk_repo.git` | [Python](#python) |

> **API endpoint:** `https://rukkyhub.com/api/v1`
> Full reference: https://rukkyhub.com/developers/api-reference

## Getting your API key

1. Sign in to your RukkyHub account.
2. Go to **My API** and generate an API key.
3. Use it as shown below. Never expose it in client-side code.

---

## PHP

### Via Packagist (once published)

```bash
composer require rukkyhub/php
```

### Via this GitHub repo

```bash
composer config repositories.rukkyhub vcs https://github.com/xat43/Rukkyhub_sdk_repo.git
composer require rukkyhub/php
```

```php
<?php
require 'vendor/autoload.php';

use Rukkyhub\Client;

$client = new Client('YOUR_API_KEY');

// Check balance
$balance = $client->balance();
print_r($balance);

// Place an SMM order
$order = $client->add(123, 'https://example.com', 1000);
echo "Order ID: " . $order['order'] . "\n";

// Place a Custom Comments order (one comment per line)
$commentOrder = $client->addCustomComments(4519, 'https://instagram.com/post/123', [
    'Great post!',
    'Love this content',
    'Keep it up',
    'Very inspiring',
    'Thanks for sharing',
]);
echo "Order ID: " . $commentOrder['order'] . "\n";

// Check order status
$status = $client->status($order['order']);
print_r($status);

// Buy MTN airtime
$vtu = $client->vtuAirtime('mtn', '08012345678', 100, '1234');
print_r($vtu);
```

### Custom endpoint

```php
$client = new Client('YOUR_API_KEY', 'https://your-domain.com/api/v1');
```

---

## JavaScript

### Via npm (once published)

```bash
npm install rukkyhub-js
```

### Via this GitHub repo

```bash
npm install github:xat43/Rukkyhub_sdk_repo
```

### Node.js (CommonJS)

```js
const { Rukkyhub } = require('rukkyhub-js');
const client = new Rukkyhub('YOUR_API_KEY');

const balance = await client.balance();
console.log(balance);

const order = await client.add(123, 'https://example.com', 1000);
console.log('Order ID:', order.order);

// Place a Custom Comments order
const commentOrder = await client.addCustomComments(4519, 'https://instagram.com/post/123', [
  'Great post!',
  'Love this content',
  'Keep it up',
  'Very inspiring',
  'Thanks for sharing',
]);
console.log('Order ID:', commentOrder.order);
```

### Browser (ESM)

```js
import Rukkyhub from 'rukkyhub-js/index.mjs';
const client = new Rukkyhub('YOUR_API_KEY');
```

> **Security:** for browser apps, proxy requests through your own backend and never ship the API key to the client.

---

## Python

### Via PyPI (once published)

```bash
pip install rukkyhub-sdk
```

### Via this GitHub repo

```bash
pip install git+https://github.com/xat43/Rukkyhub_sdk_repo.git
```

```python
from rukkyhub import Rukkyhub

client = Rukkyhub("YOUR_API_KEY")

print(client.balance())

order = client.add(service=123, link="https://example.com", quantity=1000)
print("Order ID:", order["order"])

# Place a Custom Comments order
comment_order = client.add_custom_comments(
    service=4519,
    link="https://instagram.com/post/123",
    comments=["Great post!", "Love this content", "Keep it up", "Very inspiring", "Thanks for sharing"],
)
print("Order ID:", comment_order["order"])
```

---

## Actions

All SDKs expose a `request(action, params)` method plus typed helpers.

| Action | Description |
| --- | --- |
| `balance` | Account balance |
| `services` | Available SMM services |
| `add` | Place an SMM order |
| `add_bulk` | Place multiple orders at once |
| `status` | Order status |
| `cancel` | Cancel an order (if allowed) |
| `vtu_airtime` | Buy airtime |
| `vtu_data` | Buy data plan |
| `vtu_sme` | Buy SME data |
| `vtu_cable` | Subscribe cable TV |
| `vtu_electricity` | Pay electricity |
| `vtu_education` | Pay education/WAEC/JAMB |
| `vtu_recharge_card` | Buy recharge cards |
| `vtu_data_plans` | List data plans |
| `vtu_sme_plans` | List SME plans |
| `vtu_cable_plans` | List cable packages |
| `vtu_electric_discos` | List electricity discos |
| `vtu_cable_verify` | Verify cable subscription |
| `vtu_electricity_verify` | Verify electricity account |
| `vtu_status` | VTU order status |
| `giftcard_cards` | Gift card brands |
| `giftcard_trade` | Trade a gift card |
| `giftcard_trades` | List gift card trades |

See the [API Reference](https://rukkyhub.com/developers/api-reference) for required parameters.

## Errors

All SDKs throw a typed error (RukkyhubException / RukkyhubError) carrying the API error message. Errors that the API returns look like `{"error": "..."}`.

## License

MIT
