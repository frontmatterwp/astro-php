<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7304 {
public static function f7304($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$l3 = ((0 - $l0) & 0xFFFFFFFF) & 3;
$l4 = (($l3 < $l1)) ? $l3 : $l1;
$t0 = $l4;
if ($t0) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t1 = ($l3 >= $l4);
if ($t1) { break 1; }
$t2 = ($l5 >= $l1);
if ($t2) { break 1; }
do {
do {
do {
$l6 = ($l0 + $l3) & 0xFFFFFFFF;
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = ord($__astroCompiler_M[$t3]);
$t4 = (((($l7 + 4294967286) & 0xFFFFFFFF) & 255) < 4);
if ($t4) { break 1; }
$t5 = ($l7 === 194);
if ($t5) { break 2; }
$t6 = ($l7 !== 226);
if ($t6) { break 6; }
$t7 = ((($l3 + 2) & 0xFFFFFFFF) >= $l1);
if ($t7) { break 6; }
$t8 = (($l6 + 1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 128);
if ($t9) { break 6; }
$t10 = (($l6 + 2) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l5 = ($l5 + ((int)((((ord($__astroCompiler_M[$t10])) & 254) === 168)))) & 0xFFFFFFFF;
break 6;
} while (false);
$l8 = ($l5 + 1) & 0xFFFFFFFF;
$t11 = ($l7 === 13);
if ($t11) { break 2; }
break 4;
} while (false);
$t12 = ((($l3 + 1) & 0xFFFFFFFF) >= $l1);
if ($t12) { break 4; }
$t13 = (($l6 + 1) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l5 = ($l5 + ((int)(((ord($__astroCompiler_M[$t13])) === 133)))) & 0xFFFFFFFF;
break 4;
} while (false);
$t14 = ((($l3 + 1) & 0xFFFFFFFF) >= $l1);
if ($t14) { break 2; }
$t15 = (($l6 + 1) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l5 = (((ord($__astroCompiler_M[$t15])) === 10)) ? $l5 : $l8;
break 3;
} while (false);
C799::f799(($l2 + 8) & 0xFFFFFFFF, $l3, $l0, $l1, 1196128);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l0 = unpack('V', $__astroCompiler_M, $t17)[1];
break 4;
} while (false);
$l5 = $l8;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t18 = ($l1 > 3);
if ($t18) { break 1; }
$l7 = 0;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t19 = ($l3 >= $l1);
if ($t19) { break 1; }
$t20 = ($l7 < $l1);
if ($t20) { break 2; }
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = ((($l5 + ((__mul32($l9, 16843009)) >> (24 & 31))) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
return $s0;
} while (false);
do {
do {
do {
do {
do {
$l4 = ($l0 + $l3) & 0xFFFFFFFF;
$t21 = $l4; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l6 = ord($__astroCompiler_M[$t21]);
$t22 = (((($l6 + 4294967286) & 0xFFFFFFFF) & 255) < 4);
if ($t22) { break 1; }
$t23 = ($l6 === 194);
if ($t23) { break 2; }
$t24 = ($l6 !== 226);
if ($t24) { break 5; }
$t25 = ((($l3 + 2) & 0xFFFFFFFF) >= $l1);
if ($t25) { break 5; }
$t26 = (($l4 + 1) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) !== 128);
if ($t27) { break 5; }
$t28 = $l0 + 2; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l7 = ($l7 + ((int)((((ord($__astroCompiler_M[$t28])) & 254) === 168)))) & 0xFFFFFFFF;
break 5;
} while (false);
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$t29 = ($l6 === 13);
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = ((($l3 + 1) & 0xFFFFFFFF) >= $l1);
if ($t30) { break 3; }
$t31 = (($l4 + 1) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l7 = ($l7 + ((int)(((ord($__astroCompiler_M[$t31])) === 133)))) & 0xFFFFFFFF;
break 3;
} while (false);
$t32 = ((($l3 + 1) & 0xFFFFFFFF) >= $l1);
if ($t32) { break 1; }
$t33 = (($l4 + 1) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l7 = (((ord($__astroCompiler_M[$t33])) === 10)) ? $l7 : $l8;
break 2;
} while (false);
$l7 = $l8;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
$l6 = $l3 & 2139062143;
$l11 = $l3 ^ 4294967295;
$l12 = ((((2374864269 - $l6) & 0xFFFFFFFF) & (($l6 + 1987475062) & 0xFFFFFFFF)) & $l11) >> (7 & 31);
$l7 = $l3 ^ 3806520034;
$l4 = ((((($l7 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l7) >> (7 & 31)) & 16843009;
$l13 = $l3 >> (24 & 31);
$l8 = (($l6 ^ 218959117) + 2139062143) & 0xFFFFFFFF;
$l7 = 0;
do {
$l14 = $l3 ^ 3267543746;
$l14 = ((($l14 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l14;
$t35 = (($l14 & 2155905152) === 2155905152);
if ($t35) { break 1; }
$l7 = $l3 ^ 2240120197;
$l7 = ((((((($l7 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l7) ^ 4294967295) >> (15 & 31)) & (($l14 ^ 4294967295) >> (7 & 31))) & 65793;
$t36 = ($l1 === 4);
if ($t36) { break 1; }
$t37 = ($l13 !== 194);
if ($t37) { break 1; }
$t38 = $l0 + 4; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l7 = (((ord($__astroCompiler_M[$t38])) === 133)) ? ($l7 | 16777216) : $l7;
} while (false);
$l8 = $l8 | $l3;
$l12 = $l12 & 16843009;
do {
$t39 = ($l4 === 16843009);
if ($t39) { break 1; }
do {
$l4 = ($l4 ^ 65793) & ((((($l6 + 2139062143) & 0xFFFFFFFF) | $l11) >> (15 & 31)) ^ 65793);
$t40 = ($l4 === 0);
if ($t40) { break 1; }
$l7 = ($l7 + ((((((((($l3 >> (1 & 31)) & 2139062143) ^ 1414812756) + 2139062143) & 0xFFFFFFFF) ^ 4294967295) >> (23 & 31)) & $l4) & 257)) & 0xFFFFFFFF;
} while (false);
$t41 = ($l1 === 4);
if ($t41) { break 1; }
do {
do {
$t42 = (($l3 & 16711680) !== 14811136);
if ($t42) { break 1; }
$t43 = ($l13 !== 128);
if ($t43) { break 1; }
$l4 = 65536;
$l14 = 4;
break 2;
} while (false);
$t44 = ($l1 < 6);
if ($t44) { break 2; }
$t45 = ($l13 !== 226);
if ($t45) { break 2; }
$t46 = $l0 + 4; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) !== 128);
if ($t47) { break 2; }
$l4 = 16777216;
$l14 = 5;
} while (false);
$t48 = (($l0 + $l14) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l7 = ($l7 + (((((ord($__astroCompiler_M[$t48])) & 254) === 168)) ? $l4 : 0)) & 0xFFFFFFFF;
} while (false);
$l7 = ($l7 + $l12) & 0xFFFFFFFF;
do {
$t49 = (($l8 & 2155905152) === 2155905152);
if ($t49) { break 1; }
$l7 = ($l7 - (((((((($l6 ^ 168430090) + 2139062143) & 0xFFFFFFFF) | $l3) ^ 4294967295) >> (15 & 31)) & (($l8 >> (7 & 31)) ^ 4294967295)) & 65793)) & 0xFFFFFFFF;
$t50 = ($l1 === 4);
if ($t50) { break 1; }
$t51 = ($l13 !== 13);
if ($t51) { break 1; }
$t52 = $l0 + 4; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$l7 = (((ord($__astroCompiler_M[$t52])) === 10)) ? (($l7 + 4278190080) & 0xFFFFFFFF) : $l7;
} while (false);
C799::f799($l2, 4, $l0, $l1, 1196144);
$l1 = ($l10 + 1) & 0xFFFFFFFF;
$t53 = $l1;
$l1 = (int)(($l1 === 63));
$l10 = ($l1) ? 0 : $t53;
$l3 = ($l7 + $l9) & 0xFFFFFFFF;
$l9 = ($l1) ? 0 : $l3;
$l5 = ($l5 + (($l1) ? ((__mul32($l3, 16843009)) >> (24 & 31)) : 0)) & 0xFFFFFFFF;
$t54 = $l2 + 4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l0 = unpack('V', $__astroCompiler_M, $t55)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
