from django.urls import path
from components.views import (
  
  # layouts
  layouts_horizontal,
  layouts_dark_sidebar,
  layouts_small_sidebar,
  layouts_icon_sidebar,
  layouts_colored_sidebar,
  layouts_boxed_sidebar,
    
)

app_name = "components"

urlpatterns = [
    
  # layouts
  path('layouts/horizontal',view=layouts_horizontal,name="layouts.horizontal"),
  path('layouts/dark_sidebar',view=layouts_dark_sidebar,name="layouts.dark_sidebar"),
  path('layouts/small_sidebar',view=layouts_small_sidebar,name="layouts.small_sidebar"),
  path('layouts/icon_sidebar',view=layouts_icon_sidebar,name="layouts.icon_sidebar"),
  path('layouts/colored_sidebar',view=layouts_colored_sidebar,name="layouts.colored_sidebar"),
  path('layouts/boxed_sidebar',view=layouts_boxed_sidebar,name="layouts.boxed_sidebar"),

]
