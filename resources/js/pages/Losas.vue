<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { LayoutGrid, Plus, Search, Filter, MapPin, Calendar } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Inicio',
        href: '/dashboard',
    },
    {
        title: 'Losas',
        href: '/losas',
    },
];

// Datos de ejemplo de losas deportivas
const losas = [
    {
        id: 1,
        nombre: 'Losa Deportiva Central',
        ubicacion: 'Centro Deportivo Principal',
        tipo: 'Fútbol',
        capacidad: 22,
        estado: 'disponible',
        imagen: null,
        reservasHoy: 3,
    },
    {
        id: 2,
        nombre: 'Cancha de Baloncesto Norte',
        ubicacion: 'Parque Norte',
        tipo: 'Baloncesto',
        capacidad: 10,
        estado: 'ocupada',
        imagen: null,
        reservasHoy: 5,
    },
    {
        id: 3,
        nombre: 'Cancha de Voleibol Sur',
        ubicacion: 'Complejo Sur',
        tipo: 'Voleibol',
        capacidad: 12,
        estado: 'disponible',
        imagen: null,
        reservasHoy: 2,
    },
    {
        id: 4,
        nombre: 'Losa Multiusos Este',
        ubicacion: 'Centro Comunitario Este',
        tipo: 'Multiuso',
        capacidad: 30,
        estado: 'mantenimiento',
        imagen: null,
        reservasHoy: 0,
    },
    {
        id: 5,
        nombre: 'Cancha de Tenis Oeste',
        ubicacion: 'Club Deportivo Oeste',
        tipo: 'Tenis',
        capacidad: 4,
        estado: 'disponible',
        imagen: null,
        reservasHoy: 4,
    },
    {
        id: 6,
        nombre: 'Losa Deportiva Municipal',
        ubicacion: 'Estadio Municipal',
        tipo: 'Fútbol',
        capacidad: 22,
        estado: 'disponible',
        imagen: null,
        reservasHoy: 6,
    },
];

const getEstadoVariant = (estado: string) => {
    switch (estado) {
        case 'disponible':
            return 'default';
        case 'ocupada':
            return 'destructive';
        case 'mantenimiento':
            return 'secondary';
        default:
            return 'outline';
    }
};
</script>

<template>
    <Head title="Losas" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight flex items-center gap-2">
                        <LayoutGrid class="h-8 w-8" />
                        Losas Deportivas
                    </h1>
                    <p class="text-muted-foreground mt-1">
                        Gestiona las losas y canchas deportivas
                    </p>
                </div>
                <Button>
                    <Plus class="mr-2 h-4 w-4" />
                    Nueva Losa
                </Button>
            </div>

            <!-- Stats -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Total Losas</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ losas.length }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Disponibles</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">
                            {{ losas.filter(l => l.estado === 'disponible').length }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Ocupadas</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-red-600">
                            {{ losas.filter(l => l.estado === 'ocupada').length }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Reservas Hoy</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ losas.reduce((sum, l) => sum + l.reservasHoy, 0) }}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Barra de búsqueda y filtros -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex gap-4">
                        <div class="flex-1 relative">
                            <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                            <input
                                type="text"
                                placeholder="Buscar losas..."
                                class="w-full h-10 pl-10 pr-4 rounded-md border border-input bg-background"
                            />
                        </div>
                        <Button variant="outline">
                            <Filter class="mr-2 h-4 w-4" />
                            Filtros
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Grid de losas -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="losa in losas" :key="losa.id" class="hover:shadow-md transition-shadow">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-2">
                                <div class="p-2 rounded-lg bg-primary/10">
                                    <LayoutGrid class="h-5 w-5 text-primary" />
                                </div>
                            </div>
                            <Badge :variant="getEstadoVariant(losa.estado)">{{ losa.estado }}</Badge>
                        </div>
                        <CardTitle class="mt-4">{{ losa.nombre }}</CardTitle>
                        <CardDescription>
                            <div class="flex flex-col gap-1 mt-2">
                                <div class="flex items-center gap-2 text-sm">
                                    <MapPin class="h-3 w-3" />
                                    {{ losa.ubicacion }}
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <Calendar class="h-3 w-3" />
                                    {{ losa.reservasHoy }} reservas hoy
                                </div>
                            </div>
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center gap-4 text-sm">
                            <div>
                                <span class="text-muted-foreground">Tipo:</span>
                                <span class="ml-1 font-medium">{{ losa.tipo }}</span>
                            </div>
                            <div>
                                <span class="text-muted-foreground">Capacidad:</span>
                                <span class="ml-1 font-medium">{{ losa.capacidad }}</span>
                            </div>
                        </div>
                    </CardContent>
                    <CardFooter class="flex gap-2">
                        <Button variant="outline" size="sm" class="flex-1">Ver Detalles</Button>
                        <Button variant="default" size="sm" class="flex-1">Reservar</Button>
                    </CardFooter>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
