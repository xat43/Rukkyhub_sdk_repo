declare class Rukkyhub {
  constructor(apiKey: string, baseUrl?: string, options?: { timeoutMs?: number });
  request(action: string, params?: Record<string, any>): Promise<any>;
  balance(): Promise<any>;
  services(params?: Record<string, any>): Promise<any>;
  add(service: number | string, link: string, quantity?: number, extra?: Record<string, any>): Promise<any>;
  addBulk(orders: any[]): Promise<any>;
  status(order: number | string): Promise<any>;
  cancel(order: number | string): Promise<any>;
  vtuAirtime(serviceName: string, phone: string, amount: number | string, pin: string): Promise<any>;
  vtuData(network: string, plan: string, phone: string, pin: string): Promise<any>;
  vtuCable(cable: string, pkg: string, phone: string, pin: string): Promise<any>;
  vtuStatus(order: number | string): Promise<any>;
  giftcardCards(): Promise<any>;
}

declare class RukkyhubError extends Error {
  code: number;
  response: any;
}

export { Rukkyhub, RukkyhubError };
export default Rukkyhub;
