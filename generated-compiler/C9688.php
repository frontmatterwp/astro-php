<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9688 {
public static function f9688($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l0 + $l1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$l8 = ($l6 + $l7) & 0xFFFFFFFF;
$t0 = ($l8 === $l4);
if ($t0) { break 1; }
$t1 = $l8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l9 = ord($__astroCompiler_M[$t1]);
$t2 = $l9 + 1223256; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 5; } elseif ($t3 === 2) { break 2; } else { break 3; }
} while (false);
C9686::f9686(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l5, 1204940);
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C9676::f9676($l2, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = 0;
return $s0;
} while (false);
$l9 = __s8_32($l9 & 255);
$t7 = (__s32($l9) > __s32(4294967295));
if ($t7) { break 4; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3087::f3087(($l3 + 16) & 0xFFFFFFFF, $l0, $l1, $l5, ($l5 + $l7) & 0xFFFFFFFF, 1204960);
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C9676::f9676($l2, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$t11 = C9676::f9676($l2, 1204956, 3);
break 2;
} while (false);
C3087::f3087(($l3 + 24) & 0xFFFFFFFF, $l0, $l1, $l5, ($l5 + $l7) & 0xFFFFFFFF, 1204960);
$t12 = $l3 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C9676::f9676($l2, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
do {
do {
$t15 = ($l9 === 127);
if ($t15) { break 1; }
$t16 = (((($l9 + 4294967295) & 0xFFFFFFFF) & 255) > 30);
if ($t16) { break 2; }
} while (false);
$t17 = C9675::f9675($l9, $l2);
break 2;
} while (false);
$t18 = C9679::f9679($l9, $l2);
} while (false);
$l5 = ((($l5 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l6 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
