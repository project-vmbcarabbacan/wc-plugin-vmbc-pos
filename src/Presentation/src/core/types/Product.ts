export interface Product {
    id: number,
    name: string,
    price: number,
    type: string
    regular_price: number,
    stock_status: string
    image: string
    currency: string
    sale_price?: number,
    sku?: string,
    stock?: string,
    variables?: Product[]
}