<?php
namespace AstroPHP\Internal\Generated;
final class C453 {
public static function f453($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l12 = 0;
$l13 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 304; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l10 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
C468::f468(($l1 + 8) & 0xFFFFFFFF, $l0, $l10, unpack('P', $__astroPHP_M, $t2)[1]);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 48; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 64; $t11 = ((unpack('V', $__astroPHP_M, $t8)[1]) - (unpack('V', $__astroPHP_M, $t9)[1])) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = C461::f461($l0);
$l5 = $t12;
$t13 = $l0 + 208; $t14 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 72; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l11 = ((unpack('P', $__astroPHP_M, $t15)[1]) & -256) | ($l5 & 255);
$t16 = $l0 + 72; $t17 = $l11; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0 + 56; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 48; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 64; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l12 = unpack('P', $__astroPHP_M, $t20)[1];
$l13 = (((((unpack('V', $__astroPHP_M, $t18)[1]) - (unpack('V', $__astroPHP_M, $t19)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l12 & 4294967295);
$t21 = $l0 + 64; $t22 = $l13; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
do {
$t23 = $l0 + 200; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l0 + 184; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l5 >= $l6);
if ($t25) { break 1; }
$l7 = ($l12 & 0xFFFFFFFF);
$l5 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$l8 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l5) & 0xFFFFFFFF;
$t26 = $l0 + 180; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = ((($l5 + (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t27 = $l5; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l5 + 5) & 0xFFFFFFFF); $t30 = 0; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$l9 = ($l8 + 4294967280) & 0xFFFFFFFF;
$l8 = $l9;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t31 = $l9;
if ($t31) { continue 1; }
break;
}
$t32 = $l0 + 200; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l0 + 288; $t35 = $l13; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l0 + 72; $t37 = 0; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l0 + 64; $t39 = 0; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l0 + 204; $t41 = 0; if ($t40 < 0 || $t40 + 2 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255);
$t42 = $l0 + 296; $t43 = $l11; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
do {
do {
$t44 = $l0 + 544; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l0 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l0 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l8 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l9 >= 28);
if ($t47) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t48 = $l8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l9 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l8 + 16; $t51 = $l9; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l5 = $l9;
} while (false);
$l8 = $l5;
$l5 = $l8;
do {
$t52 = $l8;
if ($t52) { break 1; }
$t53 = C1786::f1786($l0, 4, 28);
$l5 = $t53;
} while (false);
do {
$l5 = $l5;
$t54 = $l5;
if ($t54) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = $l5 + 24; $t56 = 4294967295; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l5 + 8; $t58 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5 + 12; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l8 = ($l10 & 0xFFFFFFFF);
$t61 = $l5; $t62 = $l8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l5 + 16; $t64 = ($l2 + $l8) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l9 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$t65 = $l5 + 4; $t66 = $l9; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l5 + 20; $t68 = ($l9 - $l8) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
