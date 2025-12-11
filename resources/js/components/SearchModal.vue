<script setup lang="ts">
import { ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Search, Clock, TrendingUp } from 'lucide-vue-next';

interface Props {
    open: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

const searchQuery = ref('');
const searchInput = ref<HTMLInputElement | null>(null);

// Sugerencias recientes y populares
const recentSearches = [
    'Usuarios activos',
    'Permisos pendientes',
    'Losas disponibles',
];

const popularSearches = [
    'Dashboard',
    'Configuración',
    'Préstamos',
    'Calendario',
];

const handleClose = () => {
    emit('update:open', false);
    searchQuery.value = '';
};

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        console.log('Buscando:', searchQuery.value);
        // Aquí puedes implementar la lógica de búsqueda
        handleClose();
    }
};

// Enfocar input cuando se abre el modal
watch(() => props.open, (isOpen) => {
    if (isOpen) {
        setTimeout(() => {
            searchInput.value?.focus();
        }, 100);
    }
});

// Manejar tecla Enter
const handleKeydown = (e: KeyboardEvent) => {
    if (e.key === 'Enter') {
        handleSearch();
    }
};
</script>

<template>
    <Dialog :open="open" @update:open="handleClose">
        <DialogContent class="sm:max-w-2xl">
            <DialogHeader>
                <DialogTitle class="sr-only">Búsqueda</DialogTitle>
            </DialogHeader>

            <!-- Search Input -->
            <div class="relative">
                <Search class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-muted-foreground" />
                <Input
                    ref="searchInput"
                    v-model="searchQuery"
                    type="text"
                    placeholder="Buscar en el sistema..."
                    class="h-12 pl-10 pr-20 text-base"
                    @keydown="handleKeydown"
                />
                <kbd
                    class="pointer-events-none absolute right-3 top-1/2 flex h-6 -translate-y-1/2 select-none items-center gap-1 rounded border border-border bg-muted px-2 font-mono text-xs font-medium opacity-100"
                >
                    <span>ESC</span>
                </kbd>
            </div>

            <!-- Search Results / Suggestions -->
            <div class="mt-4 space-y-4">
                <!-- Recent Searches -->
                <div v-if="!searchQuery">
                    <div class="mb-2 flex items-center gap-2 text-sm font-medium text-muted-foreground">
                        <Clock class="h-4 w-4" />
                        <span>Búsquedas recientes</span>
                    </div>
                    <div class="space-y-1">
                        <Button
                            v-for="search in recentSearches"
                            :key="search"
                            variant="ghost"
                            class="w-full justify-start text-left"
                            @click="searchQuery = search"
                        >
                            {{ search }}
                        </Button>
                    </div>
                </div>

                <!-- Popular Searches -->
                <div v-if="!searchQuery">
                    <div class="mb-2 flex items-center gap-2 text-sm font-medium text-muted-foreground">
                        <TrendingUp class="h-4 w-4" />
                        <span>Búsquedas populares</span>
                    </div>
                    <div class="space-y-1">
                        <Button
                            v-for="search in popularSearches"
                            :key="search"
                            variant="ghost"
                            class="w-full justify-start text-left"
                            @click="searchQuery = search"
                        >
                            {{ search }}
                        </Button>
                    </div>
                </div>

                <!-- Search Results (cuando hay búsqueda) -->
                <div v-if="searchQuery" class="text-center py-8 text-muted-foreground">
                    <Search class="mx-auto h-12 w-12 mb-3 opacity-50" />
                    <p>Buscando "{{ searchQuery }}"...</p>
                    <p class="text-sm mt-2">Presiona Enter para buscar</p>
                </div>
            </div>

            <!-- Footer con shortcut hint -->
            <div class="mt-4 border-t pt-4">
                <div class="flex items-center justify-between text-xs text-muted-foreground">
                    <span>Usa ⌘K para abrir en cualquier momento</span>
                    <span>ESC para cerrar</span>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
