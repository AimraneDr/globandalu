<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronDown } from 'lucide-vue-next';
import { useStoreCategories } from '@/composables/useStoreCategories';

const { categories, categoryUrl } = useStoreCategories();
</script>

<template>
    <nav class="hidden border-b bg-background lg:block" aria-label="Categories">
        <ul class="mx-auto flex max-w-7xl px-4">
            <li
                v-for="category in categories"
                :key="category.id"
                class="group relative"
            >
                <Link
                    :href="categoryUrl(category.slug)"
                    class="flex items-center gap-1 px-3 py-3 text-sm font-medium transition-colors hover:text-primary"
                >
                    {{ category.name }}
                    <ChevronDown
                        v-if="category.children?.length"
                        class="size-3.5 opacity-60"
                    />
                </Link>

                <div
                    v-if="category.children?.length"
                    class="invisible absolute start-0 top-full z-40 grid w-[34rem] grid-cols-2 gap-x-6 gap-y-1 rounded-b-md border bg-popover p-4 opacity-0 shadow-md transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100"
                >
                    <Link
                        v-for="child in category.children"
                        :key="child.id"
                        :href="categoryUrl(child.slug)"
                        class="rounded px-2 py-1.5 text-sm text-popover-foreground hover:bg-accent"
                    >
                        {{ child.name }}
                    </Link>
                </div>
            </li>
        </ul>
    </nav>
</template>