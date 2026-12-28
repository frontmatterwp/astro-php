<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C584 {
public static function f584($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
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
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) < (unpack('V', $__astroCompiler_M, $t3)[1]));
if ($t4) { break 1; }
$l9 = ($l0 + 12) & 0xFFFFFFFF;
$l10 = 2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l1 === $l10);
if ($t5) { break 3; }
$l11 = ($l9 + 12) & 0xFFFFFFFF;
$t6 = $l11; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l9; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) < (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 4; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l9 = $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 12) & 0xFFFFFFFF;
$l10 = 2;
$l8 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l1 === $l10);
if ($t9) { break 2; }
$l11 = ($l9 + 12) & 0xFFFFFFFF;
$t10 = $l11; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l9; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t10)[1]) >= (unpack('V', $__astroCompiler_M, $t11)[1]));
if ($t12) { break 3; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l9 = $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l1;
} while (false);
$t13 = ($l10 < $l4);
if ($t13) { break 1; }
do {
$t14 = ($l8 === 0);
if ($t14) { break 1; }
$l4 = $l10 >> (1 & 31);
C585::f585($l7, $l0, $l4, $l4, 1081576);
$l1 = 0;
$t15 = $l7 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l9 = unpack('V', $__astroCompiler_M, $t16)[1];
C585::f585($l7, ((($l0 + (__mul32($l10, 12))) & 0xFFFFFFFF) + (__mul32(((0 - $l4) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF, $l4, $l4, 1081592);
$t17 = $l7; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l11 = ((((__mul32($l4, 12)) + (unpack('V', $__astroCompiler_M, $t17)[1])) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t18 = $l7 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$l0 = (int)(((($l4 + 4294967295) & 0xFFFFFFFF) < $l6));
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l4 === $l1);
if ($t19) { break 3; }
$t20 = ($l5 === $l1);
if ($t20) { break 2; }
do {
$t21 = ($l0 === 0);
if ($t21) { break 1; }
C3381::f3381($l9, $l11, 3);
$l9 = ($l9 + 12) & 0xFFFFFFFF;
$l11 = ($l11 + 4294967284) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779((($l1 ^ 4294967295) + $l4) & 0xFFFFFFFF, $l6, 1081624);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l5, $l5, 1081608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = (($l10 << (1 & 31)) & 0xFFFFFFFF) | 1;
break 2;
} while (false);
do {
$t22 = $l5;
if ($t22) { break 1; }
$l1 = (((($l4 < $l1)) ? $l4 : $l1) << (1 & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l1 = (($l1 < 32)) ? $l1 : 32;
C586::f586($l0, $l1, $l2, $l3, 0, 0, $l6);
$l1 = (($l1 << (1 & 31)) & 0xFFFFFFFF) | 1;
} while (false);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
