import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { StoreCategory } from '@/types/store';

export function useStoreCategories() {
    const page = usePage();

    const categories = computed(
        () =>
            (page.props as unknown as { categories?: StoreCategory[] })
                .categories ?? [],
    );

    // Placeholder URL scheme until the catalog routes exist.
    const categoryUrl = (slug: string) => `/c/${slug}`;

    return { categories, categoryUrl };
}