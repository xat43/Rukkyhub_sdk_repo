export class Rukkyhub {
  constructor(apiKey, baseUrl = 'https://rukkyhub.com/api/v1', options = {}) {
    this.apiKey = apiKey;
    this.baseUrl = baseUrl.replace(/\/$/, '');
    this.timeoutMs = options.timeoutMs || 30000;
  }

  async request(action, params = {}) {
    const body = new URLSearchParams({ ...params, action });
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), this.timeoutMs);
    let res;
    try {
      res = await fetch(this.baseUrl, {
        method: 'POST',
        headers: {
          'X-API-KEY': this.apiKey,
          'Content-Type': 'application/x-www-form-urlencoded',
          'Accept': 'application/json',
        },
        body: body.toString(),
        signal: controller.signal,
      });
    } catch (err) {
      throw new RukkyhubError(err.name === 'AbortError' ? 'Request timed out' : err.message, 0);
    } finally {
      clearTimeout(timer);
    }
    let data;
    try { data = await res.json(); } catch { throw new RukkyhubError(`Invalid API response (HTTP ${res.status})`, res.status); }
    if (!res.ok || data.error) throw new RukkyhubError(data.error || `RukkyHub API request failed (HTTP ${res.status})`, res.status, data);
    return data;
  }

  balance() { return this.request('balance'); }
  services(params = {}) { return this.request('services', params); }
  add(service, link, quantity = 1, extra = {}) { return this.request('add', { service, link, quantity, ...extra }); }
  addBulk(orders) { return this.request('add_bulk', { orders: JSON.stringify(orders) }); }
  status(order) { return this.request('status', { order }); }
  cancel(order) { return this.request('cancel', { order }); }
  vtuAirtime(serviceName, phone, amount, pin) { return this.request('vtu_airtime', { service_name: serviceName, phone, amount, pin }); }
  vtuData(network, plan, phone, pin) { return this.request('vtu_data', { network, plan, phone, pin }); }
  vtuCable(cable, pkg, phone, pin) { return this.request('vtu_cable', { cable, package: pkg, phone, pin }); }
  vtuStatus(order) { return this.request('vtu_status', { order }); }
  giftcardCards() { return this.request('giftcard_cards'); }
}

export class RukkyhubError extends Error {
  constructor(message, code, response = null) {
    super(message);
    this.name = 'RukkyhubError';
    this.code = code;
    this.response = response;
  }
}

export default Rukkyhub;
