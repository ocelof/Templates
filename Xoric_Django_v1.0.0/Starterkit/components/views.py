from django.shortcuts import render
from django.views.generic import TemplateView
from django.contrib.auth.mixins import LoginRequiredMixin

# Create your views here.

class ComponentsView(LoginRequiredMixin,TemplateView):
    pass

# layouts
layouts_horizontal = ComponentsView.as_view(template_name="components/layouts/layouts-horizontal.html")
layouts_dark_sidebar = ComponentsView.as_view(template_name="components/layouts/layouts-dark-sidebar.html")
layouts_small_sidebar = ComponentsView.as_view(template_name="components/layouts/layouts-sidebar-sm.html")
layouts_icon_sidebar = ComponentsView.as_view(template_name="components/layouts/layouts-icon-sidebar.html")
layouts_colored_sidebar = ComponentsView.as_view(template_name="components/layouts/layouts-colored-sidebar.html")
layouts_boxed_sidebar = ComponentsView.as_view(template_name="components/layouts/layouts-boxed.html")