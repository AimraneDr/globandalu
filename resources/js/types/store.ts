export type StoreCategory = {
    id: number;
    name: string;
    slug: string;
    children?: StoreCategory[];
};

export type ProductCardData = {
    id: number;
    name: string;
    slug: string;
    price: number; // minor units
    in_stock: boolean;
    image_url: string | null;
};

export type ProductRowData = {
    key: string;
    title: string;
    slug: string | null;
    products: ProductCardData[];
};