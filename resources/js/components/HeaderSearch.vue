<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Search } from 'lucide-vue-next';

interface Props {
    variant?: 'full' | 'compact';
}

withDefaults(defineProps<Props>(), {
    variant: 'full',
});

const emit = defineEmits<{
    (e: 'click'): void;
}>();
</script>

<template>
    <div
        v-if="variant === 'full'"
        class="flex cursor-pointer items-center gap-2 rounded-md px-3 py-2 transition-colors hover:bg-accent hover:text-accent-foreground"
        @click="emit('click')"
    >
        <Search class="h-4 w-4 text-muted-foreground" />
        <span class="hidden text-sm text-muted-foreground md:inline-block">Buscar</span>
        <kbd class="pointer-events-none ml-auto hidden h-5 select-none items-center gap-1 rounded border border-border bg-muted px-1.5 font-mono text-[10px] font-medium opacity-100 sm:flex">
            <span class="text-xs">⌘</span>K
        </kbd>
    </div>
    <Button v-else variant="ghost" size="icon" class="group h-9 w-9 cursor-pointer" @click="emit('click')">
        <Search class="size-5 opacity-80 group-hover:opacity-100" />
    </Button>
</template>
