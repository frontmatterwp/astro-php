<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C798 {
public static function f798($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l1 = (int)((((ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8))) !== 0));
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l2 === $l0);
if ($t3) { break 1; }
$l3 = ($l2 - $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = 1;
do {
$t4 = $l0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = __s8_32(ord($__astroCompiler_M[$t4]));
$t5 = (__s32($l4) > __s32(4294967295));
if ($t5) { break 1; }
$l2 = 0;
$t6 = ($l4 < 4294967232);
if ($t6) { break 1; }
$l2 = (($l4 < 4294967280)) ? 1 : 2;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t7 = $l3;
if ($t7) { continue 1; }
break;
}
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
