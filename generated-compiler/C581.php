<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C581 {
public static function f581($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
do {
do {
$t0 = ($l1 < $l4);
if ($t0) { break 1; }
$l8 = 0;
do {
do {
$t1 = ($l1 < 2);
if ($t1) { break 1; }
do {
$t2 = $l0 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 40; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l10 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = (($l9 === $l10)) ? ((int)(((unpack('V', $__astroCompiler_M, $t2)[1]) < (unpack('V', $__astroCompiler_M, $t3)[1])))) : ((int)(($l9 < $l10)));
if ($t6) { break 1; }
$l9 = ($l0 + 72) & 0xFFFFFFFF;
$l10 = 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l1 === $l10);
if ($t7) { break 3; }
$t8 = $l9; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (($l9 + 4294967268) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (($l9 + 4294967292) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l11 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = (($l9 + 4294967264) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l12 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = (($l11 === $l12)) ? ((int)(((unpack('V', $__astroCompiler_M, $t8)[1]) < (unpack('V', $__astroCompiler_M, $t9)[1])))) : ((int)(($l11 < $l12)));
if ($t12) { break 4; }
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 72) & 0xFFFFFFFF;
$l10 = 2;
$l8 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = ($l1 === $l10);
if ($t13) { break 2; }
do {
$t14 = $l9; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (($l9 + 4294967268) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (($l9 + 4294967292) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = (($l9 + 4294967264) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l12 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = (((($l11 === $l12)) ? ((int)(((unpack('V', $__astroCompiler_M, $t14)[1]) < (unpack('V', $__astroCompiler_M, $t15)[1])))) : ((int)(($l11 < $l12)))) === 1);
if ($t18) { break 1; }
$l8 = 1;
break 4;
} while (false);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l1;
} while (false);
$t19 = ($l10 < $l4);
if ($t19) { break 1; }
do {
$t20 = ($l8 === 0);
if ($t20) { break 1; }
$l12 = $l10 >> (1 & 31);
C582::f582($l7, $l0, $l12, $l12, 1081576);
$l9 = 0;
$t21 = $l7 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
C582::f582($l7, ((($l0 + (__mul32($l10, 28))) & 0xFFFFFFFF) + (__mul32(((0 - $l12) & 0xFFFFFFFF), 28))) & 0xFFFFFFFF, $l12, $l12, 1081592);
$t23 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l11 = ((((__mul32($l12, 28)) + (unpack('V', $__astroCompiler_M, $t23)[1])) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
$t24 = $l7 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$l0 = (int)(((($l12 + 4294967295) & 0xFFFFFFFF) < $l5));
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l12 === $l9);
if ($t25) { break 3; }
$t26 = ($l4 === $l9);
if ($t26) { break 2; }
do {
$t27 = ($l0 === 0);
if ($t27) { break 1; }
C3381::f3381($l1, $l11, 7);
$l1 = ($l1 + 28) & 0xFFFFFFFF;
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779((($l9 ^ 4294967295) + $l12) & 0xFFFFFFFF, $l5, 1081624);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l4, $l4, 1081608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = (($l10 << (1 & 31)) & 0xFFFFFFFF) | 1;
break 2;
} while (false);
do {
$t28 = $l5;
if ($t28) { break 1; }
$l9 = (((($l4 < $l1)) ? $l4 : $l1) << (1 & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = (($l1 < 32)) ? $l1 : 32;
C583::f583($l0, $l9, $l2, $l3, 0, 0, $l6);
$l9 = (($l9 << (1 & 31)) & 0xFFFFFFFF) | 1;
} while (false);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l9;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
