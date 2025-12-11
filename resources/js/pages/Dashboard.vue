<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Grid3x3,
    CheckCircle2,
    Clock,
    Users,
    TrendingUp,
    Calendar,
    Activity,
    FileText,
} from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Inicio',
        href: dashboard().url,
    },
];

// Datos de ejemplo - En producción estos vendrían del backend
const stats = [
    {
        title: 'Total Usuarios',
        value: '248',
        icon: Users,
        description: '+32 nuevos este mes',
        trend: 'up',
        color: 'text-blue-600',
        bgColor: 'bg-blue-100 dark:bg-blue-950',
    },
    {
        title: 'Total Permisos',
        value: '15',
        icon: CheckCircle2,
        description: 'Permisos activos',
        trend: 'neutral',
        color: 'text-green-600',
        bgColor: 'bg-green-100 dark:bg-green-950',
    },
    {
        title: 'Total Losas',
        value: '12',
        icon: Grid3x3,
        description: '8 disponibles ahora',
        trend: 'up',
        color: 'text-purple-600',
        bgColor: 'bg-purple-100 dark:bg-purple-950',
    },
    {
        title: 'Préstamos Hoy',
        value: '24',
        icon: FileText,
        description: '+12% vs ayer',
        trend: 'up',
        color: 'text-orange-600',
        bgColor: 'bg-orange-100 dark:bg-orange-950',
    },
];

const recentActivity = [
    {
        id: 1,
        type: 'prestamo',
        user: 'Juan Pérez',
        losa: 'Losa 1 - Fútbol',
        time: 'Hace 5 min',
        status: 'aprobada',
        hour: '18:00 - 19:00',
    },
    {
        id: 2,
        type: 'prestamo',
        user: 'María García',
        losa: 'Losa 3 - Vóley',
        time: 'Hace 15 min',
        status: 'en uso',
        hour: '17:00 - 18:00',
    },
    {
        id: 3,
        type: 'devolucion',
        user: 'Carlos Rodríguez',
        losa: 'Losa 2 - Básquet',
        time: 'Hace 1 hora',
        status: 'completada',
        hour: '16:00 - 17:00',
    },
    {
        id: 4,
        type: 'solicitud',
        user: 'Ana Martínez',
        losa: 'Losa 5 - Tenis',
        time: 'Hace 2 horas',
        status: 'pendiente',
        hour: '19:00 - 20:00',
    },
];

const topLosas = [
    { name: 'Losa 1 - Fútbol', prestamos: 45, ocupacion: '85%' },
    { name: 'Losa 3 - Vóley', prestamos: 38, ocupacion: '72%' },
    { name: 'Losa 2 - Básquet', prestamos: 32, ocupacion: '68%' },
    { name: 'Losa 5 - Tenis', prestamos: 28, ocupacion: '55%' },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 px-4 py-6 md:px-6 lg:px-8">
            <!-- Header con acciones rápidas -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">
                        Panel de Control
                    </h1>
                    <p class="text-muted-foreground">
                        Sistema de préstamos de losas deportivas universitarias
                    </p>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline">
                        <Calendar class="mr-2 h-4 w-4" />
                        Ver Calendario
                    </Button>
                    <Button>
                        <FileText class="mr-2 h-4 w-4" />
                        Nuevo Préstamo
                    </Button>
                </div>
            </div>

            <!-- Tarjetas de estadísticas -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card v-for="stat in stats" :key="stat.title">
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            {{ stat.title }}
                        </CardTitle>
                        <div
                            :class="[stat.bgColor, 'rounded-lg p-2']"
                        >
                            <component
                                :is="stat.icon"
                                :class="[stat.color, 'h-4 w-4']"
                            />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ stat.value }}</div>
                        <p class="text-xs text-muted-foreground">
                            {{ stat.description }}
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Sección principal con 2 columnas -->
            <div class="grid gap-4 md:grid-cols-7">
                <!-- Actividad Reciente -->
                <Card class="col-span-4">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Activity class="h-5 w-5" />
                            Actividad Reciente
                        </CardTitle>
                        <CardDescription>
                            Últimas acciones en el sistema
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="activity in recentActivity"
                                :key="activity.id"
                                class="flex items-center justify-between border-b border-border pb-4 last:border-0 last:pb-0"
                            >
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-medium">
                                            {{ activity.user }}
                                        </p>
                                        <Badge
                                            :variant="
                                                activity.status === 'aprobada' || activity.status === 'completada'
                                                    ? 'default'
                                                    : activity.status === 'en uso'
                                                      ? 'default'
                                                      : activity.status === 'rechazada'
                                                        ? 'destructive'
                                                        : 'secondary'
                                            "
                                        >
                                            {{ activity.status }}
                                        </Badge>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        {{ activity.losa }}
                                        <span v-if="activity.hour">
                                            - {{ activity.hour }}
                                        </span>
                                    </p>
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    {{ activity.time }}
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Losas Más Populares -->
                <Card class="col-span-3">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <TrendingUp class="h-5 w-5" />
                            Losas Más Populares
                        </CardTitle>
                        <CardDescription>
                            Ranking por número de préstamos
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div
                                v-for="(losa, index) in topLosas"
                                :key="losa.name"
                                class="space-y-2"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary"
                                        >
                                            {{ index + 1 }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium">
                                                {{ losa.name }}
                                            </p>
                                            <p class="text-xs text-muted-foreground">
                                                {{ losa.prestamos }} préstamos
                                            </p>
                                        </div>
                                    </div>
                                    <Badge variant="outline">
                                        {{ losa.ocupacion }}
                                    </Badge>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-secondary">
                                    <div
                                        class="h-full bg-primary transition-all"
                                        :style="{
                                            width: losa.ocupacion,
                                        }"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Sección de Usuarios y Horarios Pico -->
            <div class="grid gap-4 md:grid-cols-2">
                <!-- Usuarios Activos -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Users class="h-5 w-5" />
                            Usuarios Activos
                        </CardTitle>
                        <CardDescription>
                            Estadísticas de estudiantes del mes
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium">
                                        Total Estudiantes
                                    </p>
                                    <p class="text-2xl font-bold">248</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium">
                                        Activos este mes
                                    </p>
                                    <p class="text-2xl font-bold text-green-600">
                                        186
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground"
                                        >Tasa de uso</span
                                    >
                                    <span class="font-medium">75%</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-secondary">
                                    <div
                                        class="h-full bg-green-600 transition-all"
                                        style="width: 75%"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Horarios Pico -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Clock class="h-5 w-5" />
                            Horarios Pico
                        </CardTitle>
                        <CardDescription>
                            Horas con mayor demanda
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div
                                class="flex items-center justify-between rounded-lg bg-primary/10 p-3"
                            >
                                <span class="font-medium">18:00 - 20:00</span>
                                <Badge>Alta demanda</Badge>
                            </div>
                            <div
                                class="flex items-center justify-between rounded-lg bg-orange-100 p-3 dark:bg-orange-950"
                            >
                                <span class="font-medium">16:00 - 18:00</span>
                                <Badge variant="outline">Media</Badge>
                            </div>
                            <div
                                class="flex items-center justify-between rounded-lg bg-secondary p-3"
                            >
                                <span class="font-medium">14:00 - 16:00</span>
                                <Badge variant="secondary">Baja</Badge>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
