<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Bell, Mail, Sun, Moon } from 'lucide-vue-next';
import { ref } from 'vue';

// Theme switcher
const isDark = ref(false);

const toggleTheme = () => {
    isDark.value = !isDark.value;
    document.documentElement.classList.toggle('dark');
};
</script>

<template>
    <div class="flex items-center gap-2">
        <!-- Search slot -->
        <slot name="search" />

        <!-- Gmail Link -->
        <Button variant="ghost" size="icon" as-child>
            <a href="mailto:" target="_blank" rel="noopener noreferrer">
                <Mail class="h-5 w-5" />
            </a>
        </Button>

        <!-- Notifications -->
        <Button variant="ghost" size="icon">
            <Bell class="h-5 w-5" />
        </Button>

        <!-- Theme Switcher -->
        <Button variant="ghost" size="icon" @click="toggleTheme">
            <Sun v-if="!isDark" class="h-5 w-5" />
            <Moon v-else class="h-5 w-5" />
        </Button>
    </div>
</template>
