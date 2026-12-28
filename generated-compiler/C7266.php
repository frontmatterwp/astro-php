<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7266 {
public static function f7266($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = ($l0 === $l1);
if ($t0) { break 1; }
$l1 = ($l1 - $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ($l2 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t1])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1;
if ($t2) { continue 1; }
break;
}
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
