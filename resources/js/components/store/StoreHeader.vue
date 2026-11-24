<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Heart,
    Mail,
    Menu,
    Phone,
    Search,
    ShoppingCart,
    User,
} from 'lucide-vue-next';
import { computed } from 'vue';
import StoreCategoryNav from '@/components/store/StoreCategoryNav.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { useStoreCategories } from '@/composables/useStoreCategories';
import { dashboard, home, login, register } from '@/routes';

const page = usePage();
const user = computed(() => page.props.auth.user);
const storeName = computed(() => page.props.name as string);

const { categories, categoryUrl } = useStoreCategories();

// Placeholders until settings and the cart exist.
const contact = { phone: '+000 000 000 000', email: 'contact@example.com' };
const cartCount = 0;

function search() {
    // Wired up when the catalog and search route exist.
}
</script>

<template>
    <header class="border-b bg-background">
        <!-- Top bar -->
        <div class="border-b bg-muted/50 text-xs text-muted-foreground">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-1.5"
            >
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1">
                        <Phone class="size-3" /> {{ contact.phone }}
                    </span>
                    <span class="hidden items-center gap-1 sm:flex">
                        <Mail class="size-3" /> {{ contact.email }}
                    </span>
                </div>
                <div class="flex items-center gap-4">
                    <Link
                        v-if="user"
                        :href="dashboard()"
                        class="hover:text-foreground"
                    >
                        My account
                    </Link>
                    <template v-else>
                        <Link :href="login()" class="hover:text-foreground">
                            Log in
                        </Link>
                        <Link :href="register()" class="hover:text-foreground">
                            Create account
                        </Link>
                    </template>
                </div>
            </div>
        </div>

        <!-- Main header -->
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3">
            <Sheet>
                <SheetTrigger as-child>
                    <Button
                        variant="ghost"
                        size="icon"
                        class="lg:hidden"
                        aria-label="Open categories"
                    >
                        <Menu class="size-5" />
                    </Button>
                </SheetTrigger>
                <SheetContent side="left" class="w-80 overflow-y-auto p-4">
                    <SheetHeader class="p-0 pb-2">
                        <SheetTitle>Categories</SheetTitle>
                    </SheetHeader>
                    <ul class="space-y-1">
                        <li v-for="category in categories" :key="category.id">
                            <details class="group">
                                <summary
                                    class="flex cursor-pointer list-none items-center justify-between rounded px-2 py-2 text-sm font-medium hover:bg-accent"
                                >
                                    {{ category.name }}
                                    <span
                                        class="text-muted-foreground transition-transform group-open:rotate-90 rtl:group-open:-rotate-90"
                                        >›</span
                                    >
                                </summary>
                                <ul class="ms-3 border-s ps-3">
                                    <li
                                        v-for="child in category.children"
                                        :key="child.id"
                                    >
                                        <Link
                                            :href="categoryUrl(child.slug)"
                                            class="block rounded px-2 py-1.5 text-sm text-muted-foreground hover:bg-accent hover:text-foreground"
                                        >
                                            {{ child.name }}
                                        </Link>
                                    </li>
                                </ul>
                            </details>
                        </li>
                    </ul>
                </SheetContent>
            </Sheet>

            <Link :href="home()" class="text-lg font-bold tracking-tight">
                {{ storeName }}
            </Link>

            <form
                class="relative mx-2 hidden max-w-xl flex-1 sm:block"
                role="search"
                @submit.prevent="search"
            >
                <Input
                    type="search"
                    name="q"
                    placeholder="Search products..."
                    class="pe-10"
                />
                <Button
                    type="submit"
                    variant="ghost"
                    size="icon"
                    class="absolute end-0 top-0"
                    aria-label="Search"
                >
                    <Search class="size-4" />
                </Button>
            </form>

            <div class="ms-auto flex items-center gap-1">
                <Button variant="ghost" size="icon" aria-label="Favorites">
                    <Heart class="size-5" />
                </Button>
                <Button
                    variant="ghost"
                    size="icon"
                    class="relative"
                    aria-label="Cart"
                >
                    <ShoppingCart class="size-5" />
                    <span
                        class="absolute -end-0.5 -top-0.5 flex size-4 items-center justify-center rounded-full bg-primary text-[10px] font-medium text-primary-foreground"
                    >
                        {{ cartCount }}
                    </span>
                </Button>
                <Button
                    v-if="!user"
                    variant="ghost"
                    size="icon"
                    as-child
                    class="sm:hidden"
                >
                    <Link :href="login()" aria-label="Log in">
                        <User class="size-5" />
                    </Link>
                </Button>
            </div>
        </div>

        <StoreCategoryNav />
    </header>
</template>