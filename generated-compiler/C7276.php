<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7276 {
public static function f7276($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 1024) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
$t1 = $l0 + 976; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 >= (ord($__astroCompiler_M[$t1])));
if ($t2) { break 2; }
C7308::f7308(($l3 + 16) & 0xFFFFFFFF, $l0, $l1, $l2);
$t3 = $l3 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C7254::f7254(unpack('V', $__astroCompiler_M, $t4)[1]);
$l5 = $t5;
$l6 = ($l5 + 8) & 0xFFFFFFFF;
$t6 = C7254::f7254($l4);
$l4 = $t6;
$t7 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l7 = ord($__astroCompiler_M[$t7]);
do {
do {
do {
do {
$t8 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 1);
if ($t9) { break 1; }
$t10 = (($l7 & 1) === 0);
if ($t10) { break 3; }
$l7 = ($l4 + 8) & 0xFFFFFFFF;
$t11 = $l4 + 984; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l4 = ord($__astroCompiler_M[$t11]);
$t12 = $l5 + 984; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((($l4 + (ord($__astroCompiler_M[$t12]))) & 0xFFFFFFFF) > 27);
if ($t13) { break 4; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l4 === 0);
if ($t14) { break 3; }
C7275::f7275(($l3 + 16) & 0xFFFFFFFF, $l7, 0);
C7287::f7287($l6, ($l3 + 16) & 0xFFFFFFFF);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l7 & 1;
if ($t15) { break 6; }
C7271::f7271(($l3 + 8) & 0xFFFFFFFF, $l6);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
C7271::f7271($l3, $l4);
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
$t17 = $l3 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ((($l5 + $l8) & 0xFFFFFFFF) < 1005);
if ($t19) { break 1; }
C7272::f7272(($l3 + 16) & 0xFFFFFFFF, $l6, $l8, $l7, $l5);
C7264::f7264($l4);
__copy($__astroCompiler_M, $l4, ($l3 + 16) & 0xFFFFFFFF, 1008);
break 8;
} while (false);
C7313::f7313($l6, $l7, $l5);
} while (false);
C7275::f7275(($l3 + 16) & 0xFFFFFFFF, $l0, $l2);
C7259::f7259(($l3 + 48) & 0xFFFFFFFF);
C7311::f7311($l0, $l1);
$l4 = 1;
break 7;
} while (false);
C11527::f11527(1196948, 34, 1197000);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7314::f7314($l6, $l7);
break 4;
} while (false);
C11753::f11753(1196684, 29, 1196916);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1196732, 35, 1196932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11527::f11527(1196948, 34, 1196984);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7311::f7311($l0, $l1);
C7311::f7311($l0, $l2);
$l4 = 0;
} while (false);
$__astroCompiler_G0 = ($l3 + 1024) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
