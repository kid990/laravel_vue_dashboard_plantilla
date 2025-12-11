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
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Users, Plus, Search, Filter, Mail } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Inicio',
        href: '/dashboard',
    },
    {
        title: 'Usuarios',
        href: '/usuarios',
    },
];

// Datos de ejemplo de usuarios
const usuarios = [
    {
        id: 1,
        nombre: 'Juan Pérez',
        email: 'juan.perez@example.com',
        rol: 'Administrador',
        estado: 'activo',
        avatar: null,
    },
    {
        id: 2,
        nombre: 'María García',
        email: 'maria.garcia@example.com',
        rol: 'Usuario',
        estado: 'activo',
        avatar: null,
    },
    {
        id: 3,
        nombre: 'Carlos López',
        email: 'carlos.lopez@example.com',
        rol: 'Moderador',
        estado: 'inactivo',
        avatar: null,
    },
    {
        id: 4,
        nombre: 'Ana Martínez',
        email: 'ana.martinez@example.com',
        rol: 'Usuario',
        estado: 'activo',
        avatar: null,
    },
    {
        id: 5,
        nombre: 'Pedro Sánchez',
        email: 'pedro.sanchez@example.com',
        rol: 'Usuario',
        estado: 'activo',
        avatar: null,
    },
];

const getInitials = (nombre: string) => {
    return nombre
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase();
};
</script>

<template>
    <Head title="Usuarios" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight flex items-center gap-2">
                        <Users class="h-8 w-8" />
                        Usuarios
                    </h1>
                    <p class="text-muted-foreground mt-1">
                        Gestiona los usuarios del sistema
                    </p>
                </div>
                <Button>
                    <Plus class="mr-2 h-4 w-4" />
                    Nuevo Usuario
                </Button>
            </div>

            <!-- Stats -->
            <div class="grid gap-4 md:grid-cols-4">
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Total Usuarios</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ usuarios.length }}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Activos</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-green-600">
                            {{ usuarios.filter(u => u.estado === 'activo').length }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Inactivos</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold text-amber-600">
                            {{ usuarios.filter(u => u.estado === 'inactivo').length }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader class="pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Administradores</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ usuarios.filter(u => u.rol === 'Administrador').length }}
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
                                placeholder="Buscar usuarios..."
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

            <!-- Grid de usuarios -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="usuario in usuarios" :key="usuario.id" class="hover:shadow-md transition-shadow">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <Avatar class="h-12 w-12">
                                    <AvatarImage :src="usuario.avatar" />
                                    <AvatarFallback>{{ getInitials(usuario.nombre) }}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle class="text-base">{{ usuario.nombre }}</CardTitle>
                                    <CardDescription class="flex items-center gap-1 mt-1">
                                        <Mail class="h-3 w-3" />
                                        {{ usuario.email }}
                                    </CardDescription>
                                </div>
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex gap-2">
                                <Badge variant="outline">{{ usuario.rol }}</Badge>
                                <Badge :variant="usuario.estado === 'activo' ? 'default' : 'secondary'">
                                    {{ usuario.estado }}
                                </Badge>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <Button variant="outline" size="sm" class="flex-1">Ver Perfil</Button>
                            <Button variant="ghost" size="sm" class="flex-1">Editar</Button>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
