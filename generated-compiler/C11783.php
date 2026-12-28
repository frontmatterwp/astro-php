<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11783 {
public static function f11783($l0, $l1, $l2) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
__fill($__astroCompiler_M, $l3, 0, 160);
do {
do {
do {
do {
$t0 = $l0 + 160; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 < $l2);
if ($t1) { break 1; }
$t2 = ($l4 >= 41);
if ($t2) { break 2; }
$l5 = ($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = 0;
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = ($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = $l7;
$l11 = $l9;
$t4 = ($l1 === $l5);
if ($t4) { break 9; }
$l9 = ($l11 + 4) & 0xFFFFFFFF;
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l12 = unpack('V', $__astroCompiler_M, $t5)[1];
$l13 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l13;
$t6 = ($l12 === 0);
if ($t6) { continue 1; }
break;
}
$l15 = $l12;
$l16 = 0;
$l12 = $l2;
$l1 = $l10;
$l9 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l1 >= 40);
if ($t7) { break 5; }
$t8 = $l11; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l9; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l16 = __add64((__add64($l16, (unpack('V', $__astroCompiler_M, $t8)[1]))), (__mul64((unpack('V', $__astroCompiler_M, $t9)[1]), $l15)));
$t10 = $l11; $t11 = $l16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l16 = __shru64($l16, 32);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967292) & 0xFFFFFFFF;
$t12 = $l12;
if ($t12) { continue 1; }
break;
}
$l11 = $l4;
do {
$t13 = ($l16 === 0);
if ($t13) { break 1; }
$l11 = ($l10 + $l4) & 0xFFFFFFFF;
$t14 = ($l11 >= 40);
if ($t14) { break 4; }
$t15 = (($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t16 = ($l16 & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l11 = $l6;
} while (false);
$l11 = ($l11 + $l10) & 0xFFFFFFFF;
$l8 = (($l8 > $l11)) ? $l8 : $l11;
$l1 = $l13;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l1 === $l5);
if ($t17) { break 7; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t18 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('V', $__astroCompiler_M, $t18)[1];
$l7 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l7;
$t19 = ($l9 === 0);
if ($t19) { continue 1; }
$l1 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l8 = (($l8 > $l1)) ? $l8 : $l1;
$l1 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l11, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = ($l4 >= 41);
if ($t20) { break 2; }
$l14 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l13 = ($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = 0;
$l9 = $l0;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l12 = $l10;
$l11 = $l7;
$t21 = ($l9 === $l13);
if ($t21) { break 6; }
$l7 = ($l11 + 4) & 0xFFFFFFFF;
$l10 = ($l12 + 1) & 0xFFFFFFFF;
$t22 = $l9; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$l4 = ($l9 + 4) & 0xFFFFFFFF;
$l9 = $l4;
$t23 = ($l5 === 0);
if ($t23) { continue 1; }
break;
}
$l15 = $l5;
$l16 = 0;
$l5 = $l6;
$l9 = $l12;
$l7 = $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l9 >= 40);
if ($t24) { break 3; }
$t25 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l16 = __add64((__add64($l16, (unpack('V', $__astroCompiler_M, $t25)[1]))), (__mul64((unpack('V', $__astroCompiler_M, $t26)[1]), $l15)));
$t27 = $l11; $t28 = $l16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l16 = __shru64($l16, 32);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$t29 = $l5;
if ($t29) { continue 1; }
break;
}
$l11 = $l2;
do {
do {
$t30 = ($l16 === 0);
if ($t30) { break 1; }
$l11 = ($l12 + $l2) & 0xFFFFFFFF;
$t31 = ($l11 >= 40);
if ($t31) { break 2; }
$t32 = (($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t33 = ($l16 & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l11 = $l14;
} while (false);
$l11 = ($l11 + $l12) & 0xFFFFFFFF;
$l8 = (($l8 > $l11)) ? $l8 : $l11;
$l9 = $l4;
continue 2;
} while (false);
break;
}
C11779::f11779($l11, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l9, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l4, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770(0, $l4, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroCompiler_M, $l0, $l3, 160);
$t34 = $l0 + 160; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
