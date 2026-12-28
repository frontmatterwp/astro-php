<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11127 {
public static function f11127($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = (int)((__s32($l3) > __s32(50)));
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l4) ? $l3 : 50;
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t3 = ($t2 !== (((__s32($l3) > __s32(50))) ? $l3 : 50));
if ($t3) { break 1; }
$l2 = 1;
$t4 = $l4;
if ($t4) { break 1; }
$t5 = (__s32($l3) >= __s32(51));
if ($t5) { break 1; }
$l2 = 0;
$t6 = C10237::f10237($l0, $l1);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = C10237::f10237(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t8;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
