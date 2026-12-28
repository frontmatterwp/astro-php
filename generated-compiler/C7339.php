<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7339 {
public static function f7339($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = ($l1 !== $l0);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = ($l1 - $l0) & 0xFFFFFFFF;
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t1])))) < __s32(4294967232))))) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2 = $l2;
if ($t2) { continue 1; }
break;
}
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
