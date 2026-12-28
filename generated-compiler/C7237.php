<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7237 {
public static function f7237($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
$l5 = $l1;
$l6 = $l0;
do {
$l7 = ((0 - $l0) & 0xFFFFFFFF) & 3;
$l8 = (($l7 < $l1)) ? $l7 : $l1;
$t0 = ($l8 === 0);
if ($t0) { break 1; }
$l4 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t1 = ($l7 >= $l8);
if ($t1) { break 1; }
$t2 = ($l4 < $l2);
if ($t2) { break 2; }
} while (false);
C799::f799(($l3 + 24) & 0xFFFFFFFF, $l7, $l0, $l1, 1195704);
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$l7 = ((0 - $l6) & 0xFFFFFFFF) & 3;
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
break 3;
} while (false);
do {
do {
do {
do {
do {
$l6 = ($l0 + $l7) & 0xFFFFFFFF;
$t5 = $l6; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = (((($l5 + 4294967286) & 0xFFFFFFFF) & 255) < 4);
if ($t6) { break 1; }
$t7 = ($l5 === 194);
if ($t7) { break 2; }
$t8 = ($l5 !== 226);
if ($t8) { break 5; }
$t9 = ((($l7 + 2) & 0xFFFFFFFF) >= $l1);
if ($t9) { break 5; }
$t10 = (($l6 + 1) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 128);
if ($t11) { break 5; }
$t12 = (($l6 + 2) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l4 = ($l4 + ((int)((((ord($__astroCompiler_M[$t12])) & 254) === 168)))) & 0xFFFFFFFF;
break 5;
} while (false);
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$t13 = ($l5 === 13);
if ($t13) { break 2; }
break 3;
} while (false);
$t14 = ((($l7 + 1) & 0xFFFFFFFF) >= $l1);
if ($t14) { break 3; }
$t15 = (($l6 + 1) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l4 = ($l4 + ((int)(((ord($__astroCompiler_M[$t15])) === 133)))) & 0xFFFFFFFF;
break 3;
} while (false);
$t16 = ((($l7 + 1) & 0xFFFFFFFF) >= $l1);
if ($t16) { break 1; }
$t17 = (($l6 + 1) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l4 = (((ord($__astroCompiler_M[$t17])) === 10)) ? $l4 : $l9;
break 2;
} while (false);
$l4 = $l9;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t18 = (($l7 < $l5)) ? $l7 : $l5;
if ($t18) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l5 < 4);
if ($t19) { break 2; }
$t20 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$l9 = $l7 & 2139062143;
$l10 = $l7 ^ 4294967295;
$l11 = ((((2374864269 - $l9) & 0xFFFFFFFF) & (($l9 + 1987475062) & 0xFFFFFFFF)) & $l10) >> (7 & 31);
$l8 = $l7 ^ 3806520034;
$l12 = ((((($l8 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l8) >> (7 & 31)) & 16843009;
$l13 = $l7 >> (24 & 31);
$l14 = (($l9 ^ 218959117) + 2139062143) & 0xFFFFFFFF;
$l8 = 0;
do {
$l15 = $l7 ^ 3267543746;
$l15 = ((($l15 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l15;
$t21 = (($l15 & 2155905152) === 2155905152);
if ($t21) { break 1; }
$l8 = $l7 ^ 2240120197;
$l8 = ((((((($l8 & 2139062143) + 2139062143) & 0xFFFFFFFF) | $l8) ^ 4294967295) >> (15 & 31)) & (($l15 ^ 4294967295) >> (7 & 31))) & 65793;
$t22 = ($l5 === 4);
if ($t22) { break 1; }
$t23 = ($l13 !== 194);
if ($t23) { break 1; }
$t24 = $l6 + 4; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l8 = (((ord($__astroCompiler_M[$t24])) === 133)) ? ($l8 | 16777216) : $l8;
} while (false);
$l14 = $l14 | $l7;
$l11 = $l11 & 16843009;
do {
$t25 = ($l12 === 16843009);
if ($t25) { break 1; }
do {
$l12 = ($l12 ^ 65793) & ((((($l9 + 2139062143) & 0xFFFFFFFF) | $l10) >> (15 & 31)) ^ 65793);
$t26 = ($l12 === 0);
if ($t26) { break 1; }
$l8 = ($l8 + ((((((((($l7 >> (1 & 31)) & 2139062143) ^ 1414812756) + 2139062143) & 0xFFFFFFFF) ^ 4294967295) >> (23 & 31)) & $l12) & 257)) & 0xFFFFFFFF;
} while (false);
$t27 = ($l5 === 4);
if ($t27) { break 1; }
do {
do {
$t28 = (($l7 & 16711680) !== 14811136);
if ($t28) { break 1; }
$t29 = ($l13 !== 128);
if ($t29) { break 1; }
$l12 = 65536;
$l15 = 4;
break 2;
} while (false);
$t30 = ($l5 < 6);
if ($t30) { break 2; }
$t31 = ($l13 !== 226);
if ($t31) { break 2; }
$t32 = $l6 + 4; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) !== 128);
if ($t33) { break 2; }
$l12 = 16777216;
$l15 = 5;
} while (false);
$t34 = (($l6 + $l15) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l8 = ($l8 + (((((ord($__astroCompiler_M[$t34])) & 254) === 168)) ? $l12 : 0)) & 0xFFFFFFFF;
} while (false);
$l8 = ($l8 + $l11) & 0xFFFFFFFF;
do {
$t35 = (($l14 & 2155905152) === 2155905152);
if ($t35) { break 1; }
$l8 = ($l8 - (((((((($l9 ^ 168430090) + 2139062143) & 0xFFFFFFFF) | $l7) ^ 4294967295) >> (15 & 31)) & (($l14 >> (7 & 31)) ^ 4294967295)) & 65793)) & 0xFFFFFFFF;
$t36 = ($l5 === 4);
if ($t36) { break 1; }
$t37 = ($l13 !== 13);
if ($t37) { break 1; }
$t38 = $l6 + 4; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l8 = (((ord($__astroCompiler_M[$t38])) === 10)) ? (($l8 + 4278190080) & 0xFFFFFFFF) : $l8;
} while (false);
$l7 = (((__mul32($l8, 16843009)) >> (24 & 31)) + $l4) & 0xFFFFFFFF;
$t39 = ($l7 >= $l2);
if ($t39) { break 2; }
C799::f799(($l3 + 8) & 0xFFFFFFFF, 4, $l6, $l5, 1195720);
$t40 = $l3 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l3 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l6 = unpack('V', $__astroCompiler_M, $t41)[1];
$l4 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l2 - $l4) & 0xFFFFFFFF;
$l4 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t42 = ($l7 >= $l5);
if ($t42) { break 1; }
$t43 = ($l4 >= $l9);
if ($t43) { break 1; }
do {
do {
do {
$l8 = ($l6 + $l7) & 0xFFFFFFFF;
$t44 = $l8; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l2 = ord($__astroCompiler_M[$t44]);
$t45 = (((($l2 + 4294967286) & 0xFFFFFFFF) & 255) < 4);
if ($t45) { break 1; }
$t46 = ($l2 === 194);
if ($t46) { break 2; }
$t47 = ($l2 !== 226);
if ($t47) { break 6; }
$t48 = ((($l7 + 2) & 0xFFFFFFFF) >= $l5);
if ($t48) { break 6; }
$t49 = (($l8 + 1) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ((ord($__astroCompiler_M[$t49])) !== 128);
if ($t50) { break 6; }
$t51 = (($l8 + 2) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l4 = ($l4 + ((int)((((ord($__astroCompiler_M[$t51])) & 254) === 168)))) & 0xFFFFFFFF;
break 6;
} while (false);
$l12 = ($l4 + 1) & 0xFFFFFFFF;
$t52 = ($l2 === 13);
if ($t52) { break 2; }
break 4;
} while (false);
$t53 = ((($l7 + 1) & 0xFFFFFFFF) >= $l5);
if ($t53) { break 4; }
$t54 = (($l8 + 1) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l4 = ($l4 + ((int)(((ord($__astroCompiler_M[$t54])) === 133)))) & 0xFFFFFFFF;
break 4;
} while (false);
$t55 = ((($l7 + 1) & 0xFFFFFFFF) >= $l5);
if ($t55) { break 2; }
$t56 = (($l8 + 1) & 0xFFFFFFFF); if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l4 = (((ord($__astroCompiler_M[$t56])) === 10)) ? $l4 : $l12;
break 3;
} while (false);
C799::f799(($l3 + 16) & 0xFFFFFFFF, $l7, $l6, $l5, 1195736);
$l4 = ($l0 + $l1) & 0xFFFFFFFF;
$t57 = $l3 + 20; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l7 = (0 - (unpack('V', $__astroCompiler_M, $t57)[1])) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$l5 = ($l1 + $l7) & 0xFFFFFFFF;
$t58 = $l5;
if ($t58) { break 1; }
$l5 = 0;
break 2;
} while (false);
do {
$t59 = ($l5 >= $l1);
if ($t59) { break 1; }
$t60 = (($l4 + $l7) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = (__s32((__s8_32(ord($__astroCompiler_M[$t60])))) > __s32(4294967231));
if ($t61) { break 2; }
break 3;
} while (false);
$t62 = $l7;
if ($t62) { break 2; }
$l5 = $l1;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l12;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
