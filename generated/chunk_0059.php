<?php
namespace AstroPHP\Internal\Generated;
function f1587($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f1541(($l3 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l3 + 28; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
do {
$t3 = ($l2 < 65536);
if ($t3) { break 1; }
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = ($l6 === 0);
if ($t4) { break 4; }
$l5 = ($l7 + $l6) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f1596(($l3 + 16) & 0xFFFFFFFF, $l4, unpack('V', $__astroPHP_M, $t5)[1], $l2);
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l5; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = ($l6 === 0);
if ($t10) { break 3; }
$l5 = ($l7 + $l6) & 0xFFFFFFFF;
$t11 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f1597(($l3 + 8) & 0xFFFFFFFF, $l4, unpack('V', $__astroPHP_M, $t11)[1], $l2);
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l5; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1092100, 51, 1092272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1529($l1);
$t16 = $l0 + 12; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1588($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l8 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
do {
do {
do {
do {
do {
$t0 = ($l5 >= $l4);
if ($t0) { break 1; }
$l9 = ($l3 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = $l9 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l10 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l11 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l11 < 8);
if ($t5) { break 1; }
f1551(($l8 + 24) & 0xFFFFFFFF, $l0, $l9);
$t6 = $l8 + 32; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l8 + 16; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l8 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l8 + 8; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l8 + 44; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l8 + 56; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 36; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l8 + 48; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = f1555(($l8 + 8) & 0xFFFFFFFF, $l9);
$t19 = $t18;
if ($t19) { break 4; }
f2953(1091956, 37, 1091996);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l6 + 8) & 0xFFFFFFFF;
$t20 = $l6 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l12 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l11;
if ($t21) { break 2; }
break 7;
} while (false);
$l9 = ($l6 + 8) & 0xFFFFFFFF;
$t22 = $l6 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l12 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ((unpack('V', $__astroPHP_M, $t23)[1]) === 0);
if ($t24) { break 6; }
} while (false);
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l8 + 16; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l8 + 8; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$l11 = ($l8 + 16) & 0xFFFFFFFF;
break 2;
} while (false);
$t31 = f1555(($l8 + 48) & 0xFFFFFFFF, $l9);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
$t33 = $l8 + 56; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l8 + 32; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l8 + 48; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l8 + 24; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
f1588(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
$t39 = $l8 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l8 + 32; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l8 + 8; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l8 + 24; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
f1588(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
break 6;
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$t45 = $l8 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ((unpack('V', $__astroPHP_M, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
$t47 = $l8 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l5 > 1);
if ($t48) { break 3; }
$t49 = ($l5 === 0);
if ($t49) { break 2; }
$t50 = $l8 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l11 = unpack('V', $__astroPHP_M, $t50)[1];
break 4;
} while (false);
$t51 = $l8 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = unpack('V', $__astroPHP_M, $t51)[1];
if ($t52) { break 3; }
} while (false);
f2967(0, 0, 1091892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l8 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l8 + 56; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l8 + 8; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l8 + 48; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
f1587(($l8 + 24) & 0xFFFFFFFF, ($l8 + 48) & 0xFFFFFFFF, $l1);
$t59 = $l8 + 32; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l8 + 56; $t61 = unpack('V', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l8 + 24; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l8 + 48; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l8 + 36; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l4 = unpack('V', $__astroPHP_M, $t65)[1];
$l5 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t66 = ($l5 === 0);
if ($t66) { break 3; }
do {
$t67 = ($l7 === 0);
if ($t67) { break 1; }
$l3 = __divu($l4, $l7);
f133($l6, ($l4 - (__mul32($l3, $l7))) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l4 = $l3;
continue 2;
} while (false);
break;
}
f2996(1091924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = $l11; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l5 = unpack('V', $__astroPHP_M, $t68)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t69 = ($l5 === 0);
if ($t69) { break 2; }
do {
$t70 = ($l7 === 0);
if ($t70) { break 1; }
$l4 = __divu($l5, $l7);
f133($l6, ($l5 - (__mul32($l4, $l7))) & 0xFFFFFFFF);
$l5 = $l4;
continue 2;
} while (false);
break;
}
f2996(1091908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473(($l8 + 8) & 0xFFFFFFFF);
$l5 = 0;
break 6;
} while (false);
$t71 = $l8 + 56; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l8 + 16; $t73 = unpack('V', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l8 + 48; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l8 + 8; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1092012, 37, 1092052);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l5, $l4, 1091940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
} while (false);
$l7 = ($l12 + (($l10 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t77 = $l9; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ((unpack('V', $__astroPHP_M, $t77)[1]) < $l7);
if ($t78) { break 1; }
$t79 = $l5;
if ($t79) { break 3; }
break 4;
} while (false);
f133($l6, 0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473($l0);
} while (false);
$__astroPHP_G0 = ($l8 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1589($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l2 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l3 = unpack('P', $__astroPHP_M, $t2)[1];
$l4 = __divu64($l3, $l2);
$s0 = __add64($l4, (((int)(((__sub64($l3, (__mul64($l4, $l2)))) !== 0)))));
return $s0;
} while (false);
f2995(1096580);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1590($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1481(($l2 + 20) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f122($l2, unpack('V', $__astroPHP_M, $t2)[1], 4, 4);
$t3 = $l2 + 16; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
f1480(($l2 + 8) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2957(1090628, 35, 1096548);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1591($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = (((unpack('V', $__astroPHP_M, $t1)[1]) === 4294967294)) ? (unpack('V', $__astroPHP_M, $t0)[1]) : $l2;
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = unpack('V', $__astroPHP_M, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = $l4 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = (((unpack('V', $__astroPHP_M, $t9)[1]) === 4294967294)) ? (unpack('V', $__astroPHP_M, $t8)[1]) : $l1;
$t10 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l5 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 0);
if ($t13) { break 2; }
break 3;
} while (false);
$t14 = $l5 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = unpack('V', $__astroPHP_M, $t14)[1];
if ($t15) { break 2; }
} while (false);
$t16 = 0 + 1090856; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = 0 + 1090848; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
break 2;
} while (false);
f1541(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
do {
do {
do {
do {
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) !== 1);
if ($t23) { break 1; }
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (unpack('V', $__astroPHP_M, $t24)[1]); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
f1494(($l3 + 68) & 0xFFFFFFFF, $l1);
$t26 = ($l4 !== 1);
if ($t26) { break 2; }
$t27 = $l3 + 76; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 68; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = 0 + 1090848; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l0 + 12; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = 0 + 1090856; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l0 + 20; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 11;
} while (false);
$t39 = f1592($l5, $l4);
$t40 = $t39 & 255;
if ($t40 === 0) { break 4; } elseif ($t40 === 1) { break 3; } else { break 2; }
} while (false);
f1587(($l3 + 16) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF, $l4);
$t41 = $l0 + 12; $t42 = 4294967295; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 16; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l3 + 24; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 28; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l0 + 20; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 16; $t53 = (int)(($l1 !== 0)); if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 9;
} while (false);
f1494(($l0 + 12) & 0xFFFFFFFF, $l1);
$t54 = 0 + 1090856; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = 0 + 1090848; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l0; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
break 8;
} while (false);
$t60 = f1522($l4);
$l5 = $t60;
$t61 = ($l5 === 0);
if ($t61) { break 4; }
$t62 = $l5; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l6 = unpack('V', $__astroPHP_M, $t62)[1];
$l5 = __clz32($l6);
$t63 = $l5;
if ($t63) { break 3; }
f1593($l0, $l1, $l4);
break 7;
} while (false);
$t64 = 0 + 1090672; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l0 + 8; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = 0 + 1090664; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l0; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
} while (false);
$t70 = 0 + 1090856; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l0 + 20; $t72 = unpack('V', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = 0 + 1090848; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 12; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
f1488($l2);
f1488($l1);
break 6;
} while (false);
f1495(($l3 + 68) & 0xFFFFFFFF, $l1, $l5);
f1495(($l3 + 32) & 0xFFFFFFFF, $l2, $l5);
f1593(($l3 + 44) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
do {
do {
$t76 = $l3 + 60; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l2 = unpack('V', $__astroPHP_M, $t76)[1];
$l1 = ($l3 + 56) & 0xFFFFFFFF;
$t77 = $l3 + 56; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t77)[1]) === 4294967294));
$t78 = (($l4) ? $l2 : $l1); if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ((unpack('V', $__astroPHP_M, $t78)[1]) === 4294967295);
if ($t79) { break 1; }
$t80 = (($l4) ? (($l2 + 8) & 0xFFFFFFFF) : (($l3 + 64) & 0xFFFFFFFF)); if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = unpack('V', $__astroPHP_M, $t80)[1];
if ($t81) { break 2; }
break 4;
} while (false);
$t82 = (($l4) ? (($l2 + 4) & 0xFFFFFFFF) : (($l3 + 60) & 0xFFFFFFFF)); if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ((unpack('V', $__astroPHP_M, $t82)[1]) !== 1);
if ($t83) { break 3; }
} while (false);
f1499(($l3 + 68) & 0xFFFFFFFF, $l1, (int)(($l6 === 0)), ($l6) ? $l5 : 0);
break 3;
} while (false);
f2988(1092084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1494(($l3 + 68) & 0xFFFFFFFF, $l1);
} while (false);
$t84 = $l3 + 52; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 8; $t86 = unpack('V', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 44; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l0; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l3 + 68; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l0 + 12; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l3 + 76; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 20; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
f1473(($l3 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
f1488($l2);
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2957(1092100, 51, 1092128);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1592($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1541(($l2 + 8) & 0xFFFFFFFF, $l0);
f1541($l2, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = f1563(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1]);
$l0 = $t4;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1593($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = (((unpack('V', $__astroPHP_M, $t1)[1]) === 4294967294)) ? (unpack('V', $__astroPHP_M, $t0)[1]) : $l1;
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l5 < 129);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l6 > 64);
if ($t9) { break 2; }
} while (false);
f1494(($l3 + 88) & 0xFFFFFFFF, $l1);
f1541(($l3 + 40) & 0xFFFFFFFF, $l2);
$t10 = $l3 + 44; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$l1 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t11 = ($l7 === 0);
if ($t11) { break 2; }
$l2 = ($l7 + 4294967294) & 0xFFFFFFFF;
$t12 = ($l7 !== 1);
if ($t12) { break 3; }
f2967($l2, 1, 1092160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l3 + 76) & 0xFFFFFFFF;
f1515(($l3 + 120) & 0xFFFFFFFF, $l4);
$l5 = __clz32($l5);
$t13 = (2 << (($l5 ^ 31) & 31)) & 0xFFFFFFFF;
$l5 = 2147483648 >> ($l5 & 31);
$l5 = (($l6 > $l5)) ? $t13 : $l5;
f1594(($l3 + 64) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l5);
$t14 = $l3 + 72; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l3 + 56; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 64; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 48; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
do {
do {
$t20 = f1559(($l3 + 48) & 0xFFFFFFFF, $l2);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = $l3 + 72; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l3 + 96; $t24 = unpack('V', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 64; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l3 + 88; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l8 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 112; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 104; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
f1515(($l3 + 120) & 0xFFFFFFFF, $l2);
f1595($l0, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l5);
break 2;
} while (false);
f1515(($l3 + 88) & 0xFFFFFFFF, $l4);
f1515(($l3 + 104) & 0xFFFFFFFF, $l2);
$t34 = 0 + 1090856; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 128; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = 0 + 1090848; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l3 + 120; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
f1595($l0, ($l3 + 120) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, ($l5 << (1 & 31)) & 0xFFFFFFFF);
f1473($l8);
f1473(($l3 + 64) & 0xFFFFFFFF);
} while (false);
f1488($l1);
break 3;
} while (false);
f2967($l1, 0, 1092144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l3 + 40; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l9 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = (($l9 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l10 = unpack('V', $__astroPHP_M, $t41)[1];
$l1 = ($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t42 = $l3 + 88; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ((unpack('V', $__astroPHP_M, $t42)[1]) === 4294967295);
if ($t43) { break 1; }
$t44 = $l3 + 96; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l2 = unpack('V', $__astroPHP_M, $t44)[1];
break 2;
} while (false);
$t45 = $l3 + 92; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l2 = unpack('V', $__astroPHP_M, $t45)[1];
} while (false);
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l16 = unpack('V', $__astroPHP_M, $t46)[1];
$l11 = ((($l2 - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
f1483(($l3 + 104) & 0xFFFFFFFF, 0, $l11);
$l17 = $l10;
$l18 = $l17 << (32 & 63);
$l12 = ((($l3 + 104) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l3 + 88) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$t47 = ($l11 === 0);
if ($t47) { break 1; }
$t48 = f1522(($l3 + 88) & 0xFFFFFFFF);
$l1 = $t48;
$t49 = ($l1 === 0);
if ($t49) { break 4; }
do {
$t50 = $l3 + 88; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ((unpack('V', $__astroPHP_M, $t50)[1]) !== 4294967295);
if ($t51) { break 1; }
$t52 = $l3 + 92; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l2 = unpack('V', $__astroPHP_M, $t52)[1];
$l4 = $l2 | 4294967294;
break 10;
} while (false);
$t53 = $l3 + 96; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l2 = unpack('V', $__astroPHP_M, $t53)[1];
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t54 = ($l2 <= 1);
if ($t54) { break 9; }
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 92; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (((unpack('V', $__astroPHP_M, $t56)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l19 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l14 < $l10);
if ($t58) { break 2; }
$l20 = __add64($l1, $l14);
$l6 = 4294967295;
break 3;
} while (false);
do {
do {
$t59 = $l14;
if ($t59) { break 1; }
f1529(($l3 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
f1523(($l3 + 88) & 0xFFFFFFFF, $l14);
f1526(($l3 + 88) & 0xFFFFFFFF);
} while (false);
f1529(($l3 + 104) & 0xFFFFFFFF);
$t60 = $l3 + 112; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 104; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l0; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l3 + 88; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l0 + 12; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l3 + 96; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 20; $t71 = unpack('V', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 7;
} while (false);
f1596(($l3 + 32) & 0xFFFFFFFF, $l14, $l1, $l10);
$t72 = $l3 + 36; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l20 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l3 + 32; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l6 = unpack('V', $__astroPHP_M, $t73)[1];
} while (false);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l19 = ($l20 << (32 & 63)) | $l19;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t74 = __ltu64(4294967295, $l20);
if ($t74) { break 1; }
$t75 = __ltu64($l19, (__mul64($l6, $l16)));
if ($t75) { break 2; }
} while (false);
$l4 = 4294967295;
$t76 = $l3 + 92; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l1 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l3 + 88; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l2 = (int)(((unpack('V', $__astroPHP_M, $t77)[1]) === 4294967295));
$t78 = $l3 + 96; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
f1557(($l3 + 24) & 0xFFFFFFFF, $l11, ($l2) ? (($l1 & 1) ? $l13 : 4) : $l1, ($l2) ? $l1 : (unpack('V', $__astroPHP_M, $t78)[1]), 1092208);
$t79 = $l3 + 24; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l1 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l3 + 28; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
f1506(($l3 + 120) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__astroPHP_M, $t80)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9, $l7);
$t81 = $l3 + 140; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l1 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l3 + 136; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l5 = unpack('V', $__astroPHP_M, $t82)[1];
$l2 = ($l1 - $l5) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? 0 : $l2;
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t83 = $l3 + 128; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l8 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l3 + 120; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l15 = unpack('V', $__astroPHP_M, $t84)[1];
$l19 = $l6;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t85 = ($l2 === 0);
if ($t85) { break 2; }
$l5 = ($l15 + $l1) & 0xFFFFFFFF;
$t86 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = (($l8 + $l1) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l20 = __add64((__sub64((__add64($l4, (unpack('V', $__astroPHP_M, $t86)[1]))), (__mul64($l19, (unpack('V', $__astroPHP_M, $t87)[1]))))), -8589934591);
$t88 = $l5; $t89 = $l20; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l4 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t90 = ($l14 >= ($l4 ^ 4294967295));
if ($t90) { break 1; }
$t91 = $l3 + 92; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l1 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l3 + 88; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l2 = (int)(((unpack('V', $__astroPHP_M, $t92)[1]) === 4294967295));
$t93 = $l3 + 96; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
f1557(($l3 + 16) & 0xFFFFFFFF, $l11, ($l2) ? (($l1 & 1) ? $l13 : 4) : $l1, ($l2) ? $l1 : (unpack('V', $__astroPHP_M, $t93)[1]), 1092224);
$t94 = $l3 + 16; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l3 + 20; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = f1582(unpack('V', $__astroPHP_M, $t94)[1], unpack('V', $__astroPHP_M, $t95)[1], $l9, $l7);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
do {
$t97 = $l3 + 104; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ((unpack('V', $__astroPHP_M, $t97)[1]) === 4294967295);
if ($t98) { break 1; }
$t99 = $l3 + 112; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l1 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l3 + 108; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l2 = unpack('V', $__astroPHP_M, $t100)[1];
break 5;
} while (false);
$l1 = 1;
$l2 = $l12;
$t101 = $l3 + 108; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = ((unpack('V', $__astroPHP_M, $t101)[1]) === 1);
if ($t102) { break 4; }
$l1 = 0;
break 6;
} while (false);
$l19 = __add64($l19, $l18);
$l20 = __add64($l20, $l17);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1092176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = ($l11 >= $l1);
if ($t103) { break 2; }
$t104 = (($l2 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
f1521(($l3 + 8) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t106 = $l3 + 12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l14 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l3 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = (unpack('V', $__astroPHP_M, $t107)[1]) & 1;
if ($t108) { continue 1; }
break;
}
f2988(1092256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l11, $l1, 1092240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
f2967($l4, $l2, 1092192);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1594($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
do {
do {
$t4 = ($l4 <= $l2);
if ($t4) { break 1; }
f1541(($l3 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f1557($l3, $l2, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1], 1096416);
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f1517(($l3 + 20) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1]);
f1529(($l3 + 20) & 0xFFFFFFFF);
f1528($l1, $l2);
f1529($l1);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 20; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 12; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l3 + 20; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l3 + 28; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = 0 + 1090848; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = 0 + 1090856; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 8; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1595($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = ($l4 < 65);
if ($t0) { break 1; }
do {
$l6 = $l4 << (5 & 63);
$t1 = f1550($l3);
$l7 = $t1;
$t2 = ($l6 !== $l7);
if ($t2) { break 1; }
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l5 + 72; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l5 + 64; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l5 + 88; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 80; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
f1601($l0, ($l5 + 64) & 0xFFFFFFFF, $l2, ($l5 + 80) & 0xFFFFFFFF, $l4);
break 4;
} while (false);
$l6 = __sub64($l6, $l7);
f1558(($l5 + 4) & 0xFFFFFFFF, $l3, $l6);
f1600(($l5 + 80) & 0xFFFFFFFF, $l1, $l2, $l4);
f1558(($l5 + 64) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, $l6);
f1594(($l5 + 16) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, $l4);
$t15 = $l5 + 36; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 88; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 28; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 80; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
f1601(($l5 + 40) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF, $l4);
f1498(($l0 + 12) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF, $l6);
$t21 = $l5 + 48; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 40; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
break 2;
} while (false);
f1600(($l5 + 80) & 0xFFFFFFFF, $l1, $l2, $l4);
f1598($l0, ($l5 + 80) & 0xFFFFFFFF, $l3);
} while (false);
f1473($l1);
} while (false);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1596($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = $l2;
$l5 = $l3;
$l6 = __divu64((($l1 << (32 & 63)) | $l4), $l5);
$t1 = $l0; $t2 = $l6; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 4; $t4 = __sub64($l4, (__mul64($l6, $l5))); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
f2995(1092288);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1597($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 24; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 28; $t3 = (($l1 << (16 & 31)) & 0xFFFFFFFF) | ($l2 >> (16 & 31)); if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f1599(($l4 + 16) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 20; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l4 + 28; $t7 = (((unpack('V', $__astroPHP_M, $t5)[1]) << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f1599(($l4 + 8) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l2 | (($l3 << (16 & 31)) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1598($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l3 + 8; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l3; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
f1591($l0, $l3, ($l3 + 16) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1599($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$l3 = __divu($l1, $l2);
$t3 = $l0; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = ($l1 - (__mul32($l3, $l2))) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
return;
} while (false);
f2995(1096564);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1600($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l4 + 16; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l4 + 8; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
do {
do {
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
break 2;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
} while (false);
$l5 = ($l5 + $l3) & 0xFFFFFFFF;
do {
do {
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f1479(($l4 + 8) & 0xFFFFFFFF, ($l5 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = ($l5 < 2);
if ($t13) { break 1; }
$t14 = $l4 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
f1471(($l4 + 20) & 0xFFFFFFFF, $l5);
do {
$t15 = ($l6 === 0);
if ($t15) { break 1; }
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
f1472(($l4 + 20) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t16)[1]);
} while (false);
f1473($l2);
$t17 = $l4 + 28; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l4 + 16; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 20; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
} while (false);
f1524(($l4 + 8) & 0xFFFFFFFF, $l3);
f1541($l4, $l1);
$t23 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l4 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
f1519(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t23)[1], unpack('V', $__astroPHP_M, $t24)[1]);
f1529(($l4 + 8) & 0xFFFFFFFF);
$t25 = $l4 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1601($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 208) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l4 = $l4 >> (1 & 31);
f1594(($l5 + 16) & 0xFFFFFFFF, $l1, $l4);
$t0 = $l5 + 36; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l5 + 8; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l5 + 28; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l5; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
f1594(($l5 + 40) & 0xFFFFFFFF, $l2, $l4);
f1594(($l5 + 168) & 0xFFFFFFFF, $l3, $l4);
f1515(($l5 + 104) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
f1515(($l5 + 192) & 0xFFFFFFFF, ((($l5 + 168) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF);
f1602(($l5 + 80) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, $l5, ($l5 + 40) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, $l4);
$t6 = $l5 + 88; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l5 + 72; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 80; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l5 + 64; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
f1594(($l5 + 120) & 0xFFFFFFFF, ((($l5 + 80) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, $l4);
$t12 = $l5 + 140; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 112; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 132; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 104; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l5 + 188; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 200; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 180; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l5 + 192; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
f1602(($l5 + 144) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, ((($l5 + 40) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, $l4);
f1600($l0, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, $l4);
$t24 = $l5 + 164; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 20; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 156; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 12; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
f1473(($l5 + 64) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l5 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

