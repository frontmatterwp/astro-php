<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C966 {
public static function f966($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C5931::f5931(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ($l2 + (((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = $l2;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l9 === $l3);
if ($t2) { break 2; }
$t3 = $l9; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l10 = ord($__astroCompiler_M[$t3]);
$l2 = ($l9 + 8) & 0xFFFFFFFF;
$l9 = $l2;
$t4 = $l10;
if ($t4) { continue 1; }
break;
}
$l11 = ($l2 + 4294967292) & 0xFFFFFFFF;
$t5 = $l11; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C844::f844(($l1 + 20) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
C3367::f3367($l1, ($l1 + 20) & 0xFFFFFFFF);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l10 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = C716::f716($l9, $l10, 1087424, 9);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
$l5 = 1;
break 3;
} while (false);
do {
do {
$t10 = ((($l5 | $l4) & 1) === 0);
if ($t10) { break 1; }
$l9 = 0;
break 2;
} while (false);
do {
do {
$t11 = $l7 & 1;
if ($t11) { break 1; }
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = unpack('V', $__astroCompiler_M, $t12)[1];
if ($t13) { break 2; }
$l9 = 1;
break 3;
} while (false);
$l9 = ($l8 | $l6) ^ 1;
break 2;
} while (false);
$l9 = $l8 & ($l6 ^ 1);
} while (false);
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
$s0 = $l9 & 1;
return $s0;
} while (false);
do {
$t14 = C716::f716($l9, $l10, 1083272, 11);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t16 = C716::f716($l9, $l10, 1082795, 3);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
do {
$t18 = C716::f716($l9, $l10, 1083305, 4);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = $l11; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l9 + 16; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 0);
if ($t22) { break 2; }
} while (false);
$l6 = 1;
break 2;
} while (false);
$t23 = $l9 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C842::f842(((unpack('V', $__astroCompiler_M, $t23)[1]) + 8) & 0xFFFFFFFF, 1083316);
$l9 = $t24;
$l8 = $l9 | $l8;
$l6 = ($l9 ^ 1) | $l6;
} while (false);
C140::f140(($l1 + 20) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
