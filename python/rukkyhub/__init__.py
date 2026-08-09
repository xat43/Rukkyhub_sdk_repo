"""Official RukkyHub API Python client."""

import requests

DEFAULT_BASE_URL = "https://rukkyhub.com/api/v1"


class RukkyhubError(Exception):
    """Raised when the RukkyHub API returns an error."""

    def __init__(self, message, code=None, response=None):
        super().__init__(message)
        self.code = code
        self.response = response


class Rukkyhub:
    def __init__(self, api_key, base_url=DEFAULT_BASE_URL, timeout=30):
        if not api_key:
            raise ValueError("Rukkyhub: api_key is required")
        self.api_key = api_key
        self.base_url = base_url.rstrip("/")
        self.timeout = timeout

    def request(self, action, **params):
        data = {"action": action, **params}
        headers = {"X-API-KEY": self.api_key, "Accept": "application/json"}
        try:
            resp = requests.post(self.base_url, data=data, headers=headers, timeout=self.timeout)
        except requests.RequestException as e:
            raise RukkyhubError(str(e))

        try:
            payload = resp.json()
        except ValueError:
            raise RukkyhubError("Invalid API response (HTTP %s)" % resp.status_code, resp.status_code)

        if resp.status_code >= 400 or payload.get("error"):
            message = payload.get("error") or "RukkyHub API request failed"
            raise RukkyhubError(message, resp.status_code, payload)
        return payload

    def balance(self):
        return self.request("balance")

    def services(self, **params):
        return self.request("services", **params)

    def add(self, service, link, quantity=1, **extra):
        return self.request("add", service=service, link=link, quantity=quantity, **extra)

    def add_custom_comments(self, service, link, comments):
        """Place a Custom Comments order.

        Args:
            service: Service ID (must be a Custom Comments type service).
            link: Post URL.
            comments: List of comment strings, or a single newline-separated string.
        """
        if isinstance(comments, (list, tuple)):
            comments = "\n".join(comments)
        return self.request("add", service=service, link=link, comments=comments)

    def add_bulk(self, orders):
        return self.request("add_bulk", orders=orders)

    def status(self, order):
        return self.request("status", order=order)

    def cancel(self, order):
        return self.request("cancel", order=order)

    def vtu_airtime(self, service_name, phone, amount, pin):
        return self.request("vtu_airtime", service_name=service_name, phone=phone, amount=amount, pin=pin)

    def vtu_data(self, network, plan, phone, pin):
        return self.request("vtu_data", network=network, plan=plan, phone=phone, pin=pin)

    def vtu_cable(self, cable, package, phone, pin):
        return self.request("vtu_cable", cable=cable, package=package, phone=phone, pin=pin)

    def vtu_status(self, order):
        return self.request("vtu_status", order=order)

    def giftcard_cards(self):
        return self.request("giftcard_cards")
