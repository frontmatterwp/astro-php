<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7308 {
public static function f7308($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
$t1 = $l1 + 976; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 >= (ord($__astroCompiler_M[$t1])));
if ($t2) { break 2; }
C7309::f7309($l4, $l1);
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l2 >= $l5);
if ($t4) { break 3; }
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l2 >= $l6);
if ($t6) { break 4; }
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = ($l3 - $l1) & 0xFFFFFFFF;
$l5 = ($l5 - $l1) & 0xFFFFFFFF;
$t7 = ($l7 >= $l5);
if ($t7) { break 5; }
$l1 = ($l6 - $l1) & 0xFFFFFFFF;
$t8 = ($l7 < $l1);
if ($t8) { break 6; }
C11779::f11779($l7, $l1, 1196832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1196684, 29, 1196716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1196732, 35, 1196768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1196596, 19, 1196784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1196596, 19, 1196800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l7, $l5, 1196816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0 + 12; $t12 = ($l5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 8; $t14 = ($l1 + (($l3 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = ($l5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = ($l1 + (($l2 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
