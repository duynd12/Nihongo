<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BookText,
    ClipboardList,
    GraduationCap,
    Home,
    LayoutDashboard,
    LayoutGrid,
    Repeat,
    TrendingUp,
    Shapes,
    Users,
    Columns2,
    ImagePlay,
    Languages,
    PencilLine,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { usePermissions } from '@/composables/usePermissions';
import { dashboard, home } from '@/routes';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as progressIndex } from '@/routes/progress';
import { index as reviewIndex } from '@/routes/review';
import { index as auditLogs } from '@/routes/admin/audit-logs';
import { index as contentIndex } from '@/routes/admin/content';
import { index as mediaIndex } from '@/routes/admin/media';
import { index as users } from '@/routes/admin/users';
import type { NavItem } from '@/types';

const { can } = usePermissions();

const learnerItems: NavItem[] = [
    { title: 'Góc học tập', href: dashboard(), icon: LayoutGrid },
    { title: 'Trang học', href: home(), icon: Home },
];

// Review and progress are personal learner pages (students only).
const studyItems = computed<NavItem[]>(() => [
    ...learnerItems,
    ...(can('progress.track')
        ? [
              { title: 'Ôn tập', href: reviewIndex(), icon: Repeat },
              { title: 'Tiến độ học', href: progressIndex(), icon: TrendingUp },
          ]
        : []),
]);

// Menus are hidden by permission for convenience; the server still checks every request.
const contentItems = computed<NavItem[]>(() =>
    can('cms.access')
        ? [
              {
                  title: 'Tổng quan CMS',
                  href: adminDashboard(),
                  icon: LayoutDashboard,
              },
              {
                  title: 'Bài học',
                  href: contentIndex('lesson'),
                  icon: GraduationCap,
              },
              {
                  title: 'Ngữ pháp',
                  href: contentIndex('grammar'),
                  icon: Shapes,
              },
              {
                  title: 'Từ vựng',
                  href: contentIndex('vocabulary'),
                  icon: BookText,
              },
              {
                  title: 'Kanji',
                  href: contentIndex('kanji'),
                  icon: Languages,
              },
              {
                  title: 'So sánh ngữ pháp',
                  href: contentIndex('comparison'),
                  icon: Columns2,
              },
              {
                  title: 'Bài tập',
                  href: contentIndex('exercise'),
                  icon: PencilLine,
              },
              ...(can('media.upload')
                  ? [
                        {
                            title: 'Thư viện media',
                            href: mediaIndex(),
                            icon: ImagePlay,
                        },
                    ]
                  : []),
          ]
        : [],
);

const adminItems = computed<NavItem[]>(() => [
    ...(can('users.manage')
        ? [{ title: 'Người dùng', href: users(), icon: Users }]
        : []),
    ...(can('audit.view')
        ? [
              {
                  title: 'Nhật ký thao tác',
                  href: auditLogs(),
                  icon: ClipboardList,
              },
          ]
        : []),
]);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="studyItems" label="Học tập" />
            <NavMain
                v-if="contentItems.length > 0"
                :items="contentItems"
                label="Nội dung"
            />
            <NavMain
                v-if="adminItems.length > 0"
                :items="adminItems"
                label="Quản trị"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
