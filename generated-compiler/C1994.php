<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1994 {
public static function f1994($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
$t2 = C2030::f2030($l1);
C2000::f2000($l0, $t2);
break 3;
} while (false);
$t3 = C2031::f2031($l1);
$l1 = $t3;
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$l4 = ($l3 + 8) & 0xFFFFFFFF;
do {
do {
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 8);
if ($t6) { break 1; }
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l4);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 40; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 32; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 24; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 44; $t16 = ($l4 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = C552::f552(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t17;
$t18 = ($l1 === 0);
if ($t18) { break 3; }
C2035::f2035($l0, $l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, $l4);
$t19 = $l2 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = ((unpack('V', $__astroCompiler_M, $t19)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l4 === 0);
if ($t21) { break 2; }
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$l6 = ($l5 + 8) & 0xFFFFFFFF;
do {
do {
$t23 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) !== 1);
if ($t24) { break 1; }
C1851::f1851($l0, $l6);
C2035::f2035($l0, ($l5 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
C1993::f1993($l0, $l6);
$t25 = $l5 + 36; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 255);
if ($t26) { break 1; }
C1847::f1847($l0, ($l5 + 36) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l3 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l1 === 0);
if ($t28) { break 2; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
