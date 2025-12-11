<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Shield, Plus, Search, Filter } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Inicio',
        href: '/dashboard',
    },
    {
        title: 'Permisos',
        href: '/permisos',
    },
];

// Datos de ejemplo de permisos
const permisos = [
    {
        id: 1,
        nombre: 'Gestionar Usuarios',
        descripcion: 'Permite crear, editar y eliminar usuarios del sistema',
        usuarios: 5,
        estado: 'activo',
    },
    {
        id: 2,
        nombre: 'Gestionar Losas',
        descripcion: 'Permite administrar las losas deportivas',
        usuarios: 8,
        estado: 'activo',
    },
    {
        id: 3,
        nombre: 'Ver Reportes',
        descripcion: 'Permite visualizar reportes y estadísticas',
        usuarios: 12,
        estado: 'activo',
    },
    {
        id: 4,
        nombre: 'Aprobar Préstamos',
        descripcion: 'Permite aprobar o rechazar solicitudes de préstamo',
        usuarios: 3,
        estado: 'activo',
    },
];
</script>

<template>
    <Head title="Permisos" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight flex items-center gap-2">
                        <Shield class="h-8 w-8" />
                        Permisos
                    </h1>
                    <p class="text-muted-foreground mt-1">
                        Gestiona los permisos y roles del sistema
                    </p>
                </div>
                <Button>
                    <Plus class="mr-2 h-4 w-4" />
                    Nuevo Permiso
                </Button>
            </div>

            <!-- Barra de búsqueda y filtros -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex gap-4">
                        <div class="flex-1 relative">
                            <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                            <input
                                type="text"
                                placeholder="Buscar permisos..."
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

            <!-- Grid de permisos -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="permiso in permisos" :key="permiso.id" class="hover:shadow-md transition-shadow">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-2">
                                <div class="p-2 rounded-lg bg-primary/10">
                                    <Shield class="h-5 w-5 text-primary" />
                                </div>
                            </div>
                            <Badge variant="default">{{ permiso.estado }}</Badge>
                        </div>
                        <CardTitle class="mt-4">{{ permiso.nombre }}</CardTitle>
                        <CardDescription>{{ permiso.descripcion }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-muted-foreground">
                                {{ permiso.usuarios }} usuarios
                            </span>
                            <div class="flex gap-2">
                                <Button variant="ghost" size="sm">Editar</Button>
                                <Button variant="ghost" size="sm">Ver</Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Stats -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Total Permisos</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ permisos.length }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Activos</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">{{ permisos.length }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Total Usuarios</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">28</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Roles</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">6</div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
