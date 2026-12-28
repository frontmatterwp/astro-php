<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7316 {
public static function f7316($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C7252::f7252(($l3 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l5 > $l1);
if ($t2) { break 1; }
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$l4 = ((($l4 << (5 & 31)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l6 = $l5 & 134217727;
$l5 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l11 = __add64((unpack('P', $__astroCompiler_M, $t5)[1]), $l7);
$t6 = ($l2 >= (($l11 & 0xFFFFFFFF)));
if ($t6) { break 2; }
$l6 = $l5;
} while (false);
$t7 = $l0 + 32; $t8 = $l8; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l0 + 24; $t10 = $l9; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l0 + 16; $t12 = $l7; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l0 + 8; $t14 = $l10; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l4 = ($l4 + 4294967264) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t17 = $l1; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l10 = __add64((unpack('P', $__astroCompiler_M, $t17)[1]), $l10);
$t18 = $l1 + 16; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$l9 = __add64((unpack('P', $__astroCompiler_M, $t18)[1]), $l9);
$t19 = $l1 + 24; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l8 = __add64((unpack('P', $__astroCompiler_M, $t19)[1]), $l8);
$l7 = $l11;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l5, $l1, 1196112);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
