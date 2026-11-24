<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import ProductRow from '@/components/store/ProductRow.vue';
import { Button } from '@/components/ui/button';
import { useStoreCategories } from '@/composables/useStoreCategories';
import type { ProductRowData } from '@/types/store';

defineProps<{ rows: ProductRowData[] }>();

const { categories, categoryUrl } = useStoreCategories();
</script>

<template>
    <Head title="Home" />

    <!-- Hero -->
    <section class="border-b bg-muted/40">
        <div
            class="mx-auto flex max-w-7xl flex-col items-start gap-6 px-4 py-14 sm:py-20"
        >
            <h1 class="max-w-2xl text-3xl font-bold tracking-tight sm:text-5xl">
                Books, school and office supplies, all in one place
            </h1>
            <p class="max-w-xl text-muted-foreground">
                Browse our catalog, order online, and pick up or get delivery.
            </p>
            <Button as-child size="lg">
                <a href="#categories">
                    Browse categories
                    <ArrowRight class="size-4 rtl:rotate-180" />
                </a>
            </Button>
        </div>
    </section>

    <!-- Category tiles -->
    <section id="categories" class="mx-auto max-w-7xl scroll-mt-4 px-4 py-12">
        <h2 class="mb-6 text-xl font-semibold">Shop by category</h2>

        <div
            v-if="categories.length"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="categoryUrl(category.slug)"
                class="group rounded-xl border bg-card p-5 transition hover:border-primary hover:shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">{{ category.name }}</h3>
                    <ArrowRight
                        class="size-4 text-muted-foreground transition group-hover:text-primary rtl:rotate-180"
                    />
                </div>
                <p
                    v-if="category.children?.length"
                    class="mt-2 line-clamp-2 text-sm text-muted-foreground"
                >
                    {{
                        category.children
                            .slice(0, 4)
                            .map((child) => child.name)
                            .join(' · ')
                    }}
                </p>
            </Link>
        </div>

        <p v-else class="text-sm text-muted-foreground">
            No categories yet. Run
            <code>php artisan db:seed --class=CategorySeeder</code>.
        </p>
    </section>

    <!-- Product rows -->
    <ProductRow
        v-for="row in rows"
        :key="row.key"
        :title="row.title"
        :href="row.slug ? categoryUrl(row.slug) : null"
        :products="row.products"
    />
</template>