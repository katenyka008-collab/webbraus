export type Category = {
    id: number;
    name: string;
    slug: string;
};

export type ItemSummary = {
    id: number;
    title: string;
    description: string;
    image_url: string | null;
    starts_at: string;
    ends_at: string;
    capacity: number;
    active_applications_count: number;
    available_spots: number;
    status: string;
    status_label: string;
    category: Category;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginator<T> = {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export type ApplicationStatus = 'active' | 'cancelled';
