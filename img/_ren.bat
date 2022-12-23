@echo off
:sequentialFileNameCleaner  [/R]  [FolderPath]
setlocal enabledelayedexpansion
for %%a in (image-*.*) do (
  set f=%%a
  set f=!f:image-=!
  set f=!f:^ (=!
  set f=!f:^)=!
  ren "%%a" "!f!"
)
pause
