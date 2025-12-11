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
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Checkbox } from '@/components/ui/checkbox';
import { 
    Settings, 
    Globe, 
    Bell, 
    Shield, 
    Mail, 
    Clock,
    Database,
    Palette
} from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Inicio',
        href: '/dashboard',
    },
    {
        title: 'Configuraciones',
        href: '/configuraciones',
    },
];
</script>

<template>
    <Head title="Configuraciones" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight flex items-center gap-2">
                        <Settings class="h-8 w-8" />
                        Configuraciones
                    </h1>
                    <p class="text-muted-foreground mt-1">
                        Administra las configuraciones generales del sistema
                    </p>
                </div>
            </div>

            <!-- Configuraciones Generales -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Configuración del Sistema -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Globe class="h-5 w-5 text-primary" />
                            <CardTitle>Sistema</CardTitle>
                        </div>
                        <CardDescription>Configuración general del sistema</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label htmlFor="siteName">Nombre del Sitio</Label>
                            <Input id="siteName" placeholder="Mi Aplicación" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="siteUrl">URL del Sitio</Label>
                            <Input id="siteUrl" placeholder="https://ejemplo.com" />
                        </div>
                        <div class="flex items-center justify-between">
                            <Label htmlFor="maintenance">Modo Mantenimiento</Label>
                            <Checkbox id="maintenance" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Notificaciones -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Bell class="h-5 w-5 text-primary" />
                            <CardTitle>Notificaciones</CardTitle>
                        </div>
                        <CardDescription>Configura las notificaciones del sistema</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <Label htmlFor="emailNotif">Notificaciones por Email</Label>
                            <Checkbox id="emailNotif" />
                        </div>
                        <div class="flex items-center justify-between">
                            <Label htmlFor="pushNotif">Notificaciones Push</Label>
                            <Checkbox id="pushNotif" />
                        </div>
                        <div class="flex items-center justify-between">
                            <Label htmlFor="smsNotif">Notificaciones SMS</Label>
                            <Checkbox id="smsNotif" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Seguridad -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Shield class="h-5 w-5 text-primary" />
                            <CardTitle>Seguridad</CardTitle>
                        </div>
                        <CardDescription>Configuración de seguridad</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <Label htmlFor="twoFactor">Autenticación de Dos Factores</Label>
                            <Checkbox id="twoFactor" />
                        </div>
                        <div class="flex items-center justify-between">
                            <Label htmlFor="passwordExpiry">Caducidad de Contraseñas</Label>
                            <Checkbox id="passwordExpiry" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="sessionTimeout">Tiempo de Sesión (minutos)</Label>
                            <Input id="sessionTimeout" type="number" placeholder="30" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Correo Electrónico -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Mail class="h-5 w-5 text-primary" />
                            <CardTitle>Correo Electrónico</CardTitle>
                        </div>
                        <CardDescription>Configuración de correo SMTP</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label htmlFor="smtpHost">Servidor SMTP</Label>
                            <Input id="smtpHost" placeholder="smtp.gmail.com" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="smtpPort">Puerto SMTP</Label>
                            <Input id="smtpPort" type="number" placeholder="587" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="smtpUser">Usuario SMTP</Label>
                            <Input id="smtpUser" placeholder="usuario@ejemplo.com" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Zona Horaria -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Clock class="h-5 w-5 text-primary" />
                            <CardTitle>Fecha y Hora</CardTitle>
                        </div>
                        <CardDescription>Configuración de zona horaria</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label htmlFor="timezone">Zona Horaria</Label>
                            <Input id="timezone" placeholder="America/Mexico_City" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="dateFormat">Formato de Fecha</Label>
                            <Input id="dateFormat" placeholder="DD/MM/YYYY" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="timeFormat">Formato de Hora</Label>
                            <Input id="timeFormat" placeholder="HH:mm:ss" />
                        </div>
                    </CardContent>
                </Card>

                <!-- Base de Datos -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Database class="h-5 w-5 text-primary" />
                            <CardTitle>Base de Datos</CardTitle>
                        </div>
                        <CardDescription>Configuración de base de datos</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <Label htmlFor="autoBackup">Respaldo Automático</Label>
                            <Checkbox id="autoBackup" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="backupFrequency">Frecuencia (días)</Label>
                            <Input id="backupFrequency" type="number" placeholder="7" />
                        </div>
                        <Button variant="outline" class="w-full">
                            Realizar Respaldo Ahora
                        </Button>
                    </CardContent>
                </Card>

                <!-- Apariencia -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Palette class="h-5 w-5 text-primary" />
                            <CardTitle>Apariencia</CardTitle>
                        </div>
                        <CardDescription>Personalización visual</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label htmlFor="primaryColor">Color Primario</Label>
                            <Input id="primaryColor" type="color" />
                        </div>
                        <div class="flex items-center justify-between">
                            <Label htmlFor="darkMode">Tema Oscuro por Defecto</Label>
                            <Checkbox id="darkMode" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="logo">Logo del Sistema</Label>
                            <Input id="logo" type="file" />
                        </div>
                    </CardContent>
                </Card>

                <!-- API y Integraciones -->
                <Card>
                    <CardHeader>
                        <div class="flex items-center gap-2">
                            <Settings class="h-5 w-5 text-primary" />
                            <CardTitle>API y Integraciones</CardTitle>
                        </div>
                        <CardDescription>Configuración de API externa</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <Label htmlFor="apiEnabled">API Habilitada</Label>
                            <Checkbox id="apiEnabled" />
                        </div>
                        <div class="space-y-2">
                            <Label htmlFor="apiKey">Clave API</Label>
                            <Input id="apiKey" type="password" placeholder="••••••••" />
                        </div>
                        <Button variant="outline" class="w-full">
                            Regenerar Clave API
                        </Button>
                    </CardContent>
                </Card>
            </div>

            <!-- Botones de acción -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex justify-end gap-4">
                        <Button variant="outline">Cancelar</Button>
                        <Button>Guardar Cambios</Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
