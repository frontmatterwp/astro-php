<?php
namespace AstroPHP\Internal\Generated;
final class C476 {
public static function f476($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 45);
if ($t4) { break 1; }
$t5 = $l1 + 64; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (__s32((__s8_32(ord($__astroPHP_M[$t7])))) > __s32(4294967295));
if ($t8) { break 1; }
$t9 = C297::f297(($l1 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t10 = $l1 + 56; $t11 = ($l3 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
do {
do {
do {
$t12 = $l1 + 60; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l4 >= $l3);
if ($t14) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l3;
$l6 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l3;
$l3 = ($l5 + $l2) & 0xFFFFFFFF;
$t15 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l7 = ord($__astroPHP_M[$t15]);
$t16 = $l7 + 1095616; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ord($__astroPHP_M[$t16]);
if ($t17) { break 2; }
$t18 = (($l3 + 1) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l7 = ord($__astroPHP_M[$t18]);
$t19 = $l7 + 1095616; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ord($__astroPHP_M[$t19]);
if ($t20) { break 5; }
$t21 = (($l3 + 2) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l7 = ord($__astroPHP_M[$t21]);
$t22 = $l7 + 1095616; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ord($__astroPHP_M[$t22]);
if ($t23) { break 4; }
$t24 = (($l3 + 3) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l3 = ord($__astroPHP_M[$t24]);
$t25 = $l3 + 1095616; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 3; }
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l3 = $l2;
$t27 = ($l2 === 32);
if ($t27) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l5;
$l3 = $l7;
$l2 = $l2;
break 7;
} while (false);
$l4 = $l5;
$l3 = $l3;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
break 6;
} while (false);
$l4 = $l5;
$l3 = $l7;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
break 5;
} while (false);
$l4 = $l5;
$l3 = $l7;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l2 = $l6;
$l3 = $l6;
$t28 = ($l4 >= $l6);
if ($t28) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l2;
$t29 = $l1 + 52; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l7 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l3 === $l7);
if ($t30) { break 1; }
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t31 = (($l3 + $l2) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l5 = ord($__astroPHP_M[$t31]);
$t32 = $l5 + 1095616; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ord($__astroPHP_M[$t32]);
if ($t33) { break 2; }
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l5;
$t34 = ((($l3 + $l5) & 0xFFFFFFFF) === $l7);
if ($t34) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l3;
$l3 = $l5;
$l2 = $l2;
break 2;
} while (false);
$t35 = $l1 + 56; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C467::f467(($l0 + 16) & 0xFFFFFFFF, $l1, 4);
$l8 = 1;
break 2;
} while (false);
$t37 = $l1 + 56; $t38 = ($l4 + $l2) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
do {
$t39 = (__s32((__s8_32($l3 & 255))) > __s32(4294967295));
if ($t39) { break 1; }
C295::f295($l1);
} while (false);
$t40 = $l1 + 208; $t41 = 4; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l1 + 72; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l8 = ((unpack('P', $__astroPHP_M, $t42)[1]) & -256) | 4;
$t43 = $l1 + 72; $t44 = $l8; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l1 + 56; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 48; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 64; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l9 = unpack('P', $__astroPHP_M, $t47)[1];
$l10 = (((((unpack('V', $__astroPHP_M, $t45)[1]) - (unpack('V', $__astroPHP_M, $t46)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l9 & 4294967295);
$t48 = $l1 + 64; $t49 = $l10; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
do {
$t50 = $l1 + 200; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l3 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 184; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l3 >= $l4);
if ($t52) { break 1; }
$l7 = ($l9 & 0xFFFFFFFF);
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l2 = ((($l4 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t53 = $l1 + 180; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t53)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t54 = $l3; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = (($l3 + 5) & 0xFFFFFFFF); $t57 = 0; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$l5 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l2 = $l5;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t58 = $l5;
if ($t58) { continue 1; }
break;
}
$t59 = $l1 + 200; $t60 = $l4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
$t61 = $l1 + 72; $t62 = 0; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 64; $t64 = 0; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l0 + 16; $t66 = $l10; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l1 + 204; $t68 = 0; if ($t67 < 0 || $t67 + 2 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255);
$t69 = $l0 + 24; $t70 = $l8; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$l8 = 1;
} while (false);
$t71 = $l0 + 8; $t72 = 0; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l0; $t74 = $l8; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
