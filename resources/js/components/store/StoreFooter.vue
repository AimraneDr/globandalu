<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useStoreCategories } from '@/composables/useStoreCategories';
import { login, register } from '@/routes';

const page = usePage();
const storeName = computed(() => page.props.name as string);
const user = computed(() => page.props.auth.user);

const { categories, categoryUrl } = useStoreCategories();
const year = new Date().getFullYear();
</script>

<template>
    <footer class="mt-16 border-t bg-muted/30">
        <div
            class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-2 lg:grid-cols-4"
        >
            <div>
                <p class="text-lg font-bold">{{ storeName }}</p>
                <p class="mt-2 text-sm text-muted-foreground">
                    Books, stationery and printing services.
                </p>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold">Shop</p>
                <ul class="space-y-2 text-sm text-muted-foreground">
                    <li v-for="category in categories" :key="category.id">
                        <Link
                            :href="categoryUrl(category.slug)"
                            class="hover:text-foreground"
                        >
                            {{ category.name }}
                        </Link>
                    </li>
                </ul>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold">Account</p>
                <ul class="space-y-2 text-sm text-muted-foreground">
                    <template v-if="!user">
                        <li>
                            <Link :href="login()" class="hover:text-foreground"
                                >Log in</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="register()"
                                class="hover:text-foreground"
                                >Create account</Link
                            >
                        </li>
                    </template>
                </ul>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold">Contact</p>
                <p class="text-sm text-muted-foreground">
                    Opening hours and address go here.
                </p>
            </div>
        </div>
        <div class="border-t py-4 text-center text-xs text-muted-foreground">
            © {{ year }} {{ storeName }}
        </div>
    </footer>
</template>