<?php
namespace AstroValidation;
function f1120($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l2 = ($__hbG0 - 192) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 288; if ($t1 + 8 > $__hbN) __oob($t1);
$l12 = unpack('P', $__hbM, $t1)[1];
do {
do {
$t2 = $l1 + 296; if ($t2 + 8 > $__hbN) __oob($t2);
$l4 = ((unpack('P', $__hbM, $t2)[1]) & 0xFFFFFFFF);
$t3 = (($l4 & 255) === 5);
if ($t3) { break 1; }
$l5 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l6 = ($l12 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t4 = $l1 + 553; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (ord($__hbM[$t4])) & 4;
if ($t5) { break 1; }
$t6 = f875(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
f729($l1, $t6);
} while (false);
f337($l1);
$t7 = $l1 + 288; if ($t7 + 8 > $__hbN) __oob($t7);
$l12 = unpack('P', $__hbM, $t7)[1];
$l5 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l6 = ($l12 & 0xFFFFFFFF);
} while (false);
f283($l1, 110);
$t8 = $l1 + 288; if ($t8 + 8 > $__hbN) __oob($t8);
$l12 = unpack('P', $__hbM, $t8)[1];
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l1 + 296; if ($t9 + 8 > $__hbN) __oob($t9);
$l13 = unpack('P', $__hbM, $t9)[1];
$l7 = ($l13 & 0xFFFFFFFF);
$l8 = $l7 & 255;
$t10 = ($l8 === 10);
if ($t10) { break 1; }
do {
do {
do {
$t11 = ($l8 === 35);
if ($t11) { break 1; }
$t12 = ($l8 === 82);
if ($t12) { break 2; }
$t13 = ($l8 !== 134);
if ($t13) { break 3; }
f1110(($l2 + 80) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, 255, 0, (int)((($l4 & 255) === 5)));
$l1 = 9;
$t14 = $l2 + 84; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
break 11;
} while (false);
f337($l1);
f1121(($l2 + 96) & 0xFFFFFFFF, $l1, $l3, ($l12 & 0xFFFFFFFF), $l6, $l5, 0, (int)((($l4 & 255) === 5)));
$t15 = $l2 + 100; if ($t15 + 4 > $__hbN) __oob($t15);
$l8 = unpack('V', $__hbM, $t15)[1];
$t16 = $l2 + 96; if ($t16 + 1 > $__hbN) __oob($t16);
$l1 = ord($__hbM[$t16]);
break 10;
} while (false);
f346(($l2 + 112) & 0xFFFFFFFF, $l1);
f337($l1);
$t17 = $l1 + 296; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = f970(ord($__hbM[$t17]));
$t19 = $t18;
if ($t19) { break 3; }
f348($l1, ($l2 + 112) & 0xFFFFFFFF);
$t20 = $l1 + 288; if ($t20 + 8 > $__hbN) __oob($t20);
$l12 = unpack('P', $__hbM, $t20)[1];
$t21 = $l1 + 296; if ($t21 + 8 > $__hbN) __oob($t21);
$l13 = unpack('P', $__hbM, $t21)[1];
$l7 = ($l13 & 0xFFFFFFFF);
} while (false);
do {
$t22 = (($l7 & 255) !== 5);
if ($t22) { break 1; }
$t23 = f355($l1);
$t24 = $t23;
if ($t24) { break 4; }
$t25 = $l1 + 288; if ($t25 + 8 > $__hbN) __oob($t25);
$l12 = unpack('P', $__hbM, $t25)[1];
$t26 = $l1 + 296; if ($t26 + 8 > $__hbN) __oob($t26);
$l13 = unpack('P', $__hbM, $t26)[1];
$l7 = ($l13 & 0xFFFFFFFF);
} while (false);
do {
$t27 = (($l7 & 255) !== 75);
if ($t27) { break 1; }
$t28 = f356($l1);
$t29 = $t28;
if ($t29) { break 5; }
$t30 = $l1 + 288; if ($t30 + 8 > $__hbN) __oob($t30);
$l12 = unpack('P', $__hbM, $t30)[1];
$t31 = $l1 + 296; if ($t31 + 8 > $__hbN) __oob($t31);
$l13 = unpack('P', $__hbM, $t31)[1];
$l7 = ($l13 & 0xFFFFFFFF);
} while (false);
$l8 = $l7 & 255;
$t32 = ($l8 === 133);
if ($t32) { break 5; }
$l9 = 0;
do {
$t33 = ($l8 !== 39);
if ($t33) { break 1; }
$l9 = ((int)((($l4 & 255) !== 5))) & ((int)((($l13 & 65536) === 0)));
} while (false);
$t34 = $l1 + 553; if ($t34 + 1 > $__hbN) __oob($t34);
$l10 = ord($__hbM[$t34]);
$t35 = $l1 + 553; $t36 = $l10 & 254; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
f830(($l2 + 72) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 76; if ($t37 + 4 > $__hbN) __oob($t37);
$l11 = unpack('V', $__hbM, $t37)[1];
$t38 = $l2 + 72; if ($t38 + 1 > $__hbN) __oob($t38);
$l8 = ord($__hbM[$t38]);
$t39 = $l1 + 553; $t40 = $l10; if ($t39 + 1 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255);
do {
do {
$t41 = $l1 + 296; if ($t41 + 1 > $__hbN) __oob($t41);
$l10 = ord($__hbM[$t41]);
$t42 = ($l10 === 25);
if ($t42) { break 1; }
$t43 = ($l10 === 43);
if ($t43) { break 2; }
f1110(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, $l8, $l11, (int)((($l4 & 255) === 5)));
$l1 = 9;
$t44 = $l2 + 36; if ($t44 + 4 > $__hbN) __oob($t44);
$l8 = unpack('V', $__hbM, $t44)[1];
break 10;
} while (false);
f946(($l2 + 48) & 0xFFFFFFFF, $l8, $l11, $l1);
$t45 = $l2 + 48; if ($t45 + 1 > $__hbN) __oob($t45);
$t46 = $l2 + 52; if ($t46 + 4 > $__hbN) __oob($t46);
f1113(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)), ord($__hbM[$t45]), unpack('V', $__hbM, $t46)[1]);
$l1 = 7;
$t47 = $l2 + 44; if ($t47 + 4 > $__hbN) __oob($t47);
$l8 = unpack('V', $__hbM, $t47)[1];
break 9;
} while (false);
$l10 = ($l12 & 0xFFFFFFFF);
$t48 = $l9 & ((int)((($l8 & 255) === 7)));
if ($t48) { break 6; }
break 7;
} while (false);
f337($l1);
f1121(($l2 + 88) & 0xFFFFFFFF, $l1, $l3, ($l12 & 0xFFFFFFFF), $l6, $l5, 2, (int)((($l4 & 255) === 5)));
$t49 = $l2 + 92; if ($t49 + 4 > $__hbN) __oob($t49);
$l8 = unpack('V', $__hbM, $t49)[1];
$t50 = $l2 + 88; if ($t50 + 1 > $__hbN) __oob($t50);
$l1 = ord($__hbM[$t50]);
break 7;
} while (false);
f1121(($l2 + 104) & 0xFFFFFFFF, $l1, $l3, ($l12 & 0xFFFFFFFF), $l6, $l5, 1, (int)((($l4 & 255) === 5)));
$t51 = $l2 + 108; if ($t51 + 4 > $__hbN) __oob($t51);
$l8 = unpack('V', $__hbM, $t51)[1];
$t52 = $l2 + 104; if ($t52 + 1 > $__hbN) __oob($t52);
$l1 = ord($__hbM[$t52]);
f376(($l2 + 112) & 0xFFFFFFFF);
break 6;
} while (false);
f1122(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)));
$t53 = $l2 + 12; if ($t53 + 4 > $__hbN) __oob($t53);
$l8 = unpack('V', $__hbM, $t53)[1];
$t54 = $l2 + 8; if ($t54 + 1 > $__hbN) __oob($t54);
$l1 = ord($__hbM[$t54]);
break 5;
} while (false);
f1122(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)));
$t55 = $l2 + 20; if ($t55 + 4 > $__hbN) __oob($t55);
$l8 = unpack('V', $__hbM, $t55)[1];
$t56 = $l2 + 16; if ($t56 + 1 > $__hbN) __oob($t56);
$l1 = ord($__hbM[$t56]);
break 4;
} while (false);
f1110(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, 255, 0, (int)((($l4 & 255) === 5)));
$l1 = 9;
$t57 = $l2 + 28; if ($t57 + 4 > $__hbN) __oob($t57);
$l8 = unpack('V', $__hbM, $t57)[1];
break 3;
} while (false);
$t58 = $l1 + 548; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = f1123($l10, unpack('V', $__hbM, $t58)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t59);
} while (false);
do {
$t60 = (($l7 & 255) !== 82);
if ($t60) { break 1; }
$t61 = $l1 + 548; if ($t61 + 4 > $__hbN) __oob($t61);
$t62 = f1124($l10, unpack('V', $__hbM, $t61)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t62);
} while (false);
f946(($l2 + 64) & 0xFFFFFFFF, $l8, $l11, $l1);
$t63 = $l2 + 64; if ($t63 + 1 > $__hbN) __oob($t63);
$t64 = $l2 + 68; if ($t64 + 4 > $__hbN) __oob($t64);
f1114(($l2 + 56) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)), ord($__hbM[$t63]), unpack('V', $__hbM, $t64)[1]);
$l1 = 8;
$t65 = $l2 + 60; if ($t65 + 4 > $__hbN) __oob($t65);
$l8 = unpack('V', $__hbM, $t65)[1];
} while (false);
$t66 = $l0; $t67 = $l1; if ($t66 + 1 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255);
$t68 = $l0 + 4; $t69 = $l8; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$__hbG0 = ($l2 + 192) & 0xFFFFFFFF;
}

function f1121($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l9 = 0;
$l8 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l8;
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l9 = ord($__hbM[$t0]);
$t1 = $l1 + 553; $t2 = $l9 & 254; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = f967($l1, $l3, $l6, 0, 0);
$l6 = $t3;
$t4 = $l1 + 553; $t5 = $l9; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f1117(($l8 + 8) & 0xFFFFFFFF, $l1, $l2, $l4, $l5, $l6, $l7);
$t6 = $l8 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
$t7 = $l8 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 4; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$__hbG0 = ($l8 + 16) & 0xFFFFFFFF;
}

function f1122($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
f953(($l6 + 16) & 0xFFFFFFFF, $l1, 6);
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 25);
if ($t1) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$t2 = $l6 + 44; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = f2562(ord($__hbM[$t2]));
$l8 = $t3;
$t4 = $l6 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$t5 = $l6 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l10 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l8;
if ($t6) { break 1; }
$t7 = f1154($l10, $l9);
$l8 = $t7;
break 2;
} while (false);
$t8 = f1155($l10, $l9);
$l8 = $t8;
} while (false);
f306($l7, $l8);
} while (false);
$t9 = f382($l1, ($l6 + 16) & 0xFFFFFFFF);
f1117(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $t9, $l5);
$t10 = $l6 + 8; if ($t10 + 1 > $__hbN) __oob($t10);
$l1 = ord($__hbM[$t10]);
$t11 = $l6 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 4; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l1; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
}

function f1123($l0, $l1) {
$t0 = f447(1073544, 63);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1073607, 47);
return $t2;
}

function f1124($l0, $l1) {
$t0 = f447(1077577, 69);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1125($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
f337($l1);
$t1 = f1029($l1);
$l3 = $t1;
$l4 = 0;
do {
$t2 = $l1 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 8);
if ($t3) { break 1; }
$t4 = f1118($l1);
$l4 = $t4;
} while (false);
do {
do {
$t5 = f334($l1, 20);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = f1029($l1);
$l5 = $t7;
break 2;
} while (false);
$l5 = 0;
$t8 = $l4;
if ($t8) { break 1; }
$t9 = $l3 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
f2786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t9)[1]);
$t10 = $l2 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = f1126(unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t12);
} while (false);
$t13 = $l1 + 548; if ($t13 + 4 > $__hbN) __oob($t13);
$l6 = unpack('V', $__hbM, $t13)[1];
do {
do {
do {
$t14 = $l1 + 544; if ($t14 + 4 > $__hbN) __oob($t14);
$l7 = unpack('V', $__hbM, $t14)[1];
$t15 = $l7 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l8 = unpack('V', $__hbM, $t15)[1];
$t16 = $l8 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l1 < 24);
if ($t17) { break 1; }
$l1 = (($l1 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t18 = $l8; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l1 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l8 + 16; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = f2853($l7, 4, 24);
$l1 = $t22;
$t23 = ($l1 === 0);
if ($t23) { break 2; }
} while (false);
$t24 = $l1 + 20; $t25 = 4294967295; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 16; $t27 = $l5; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l4; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 8; $t31 = $l3; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 4; $t33 = $l6; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = $l9; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0; $t39 = 15; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1126($l0, $l1) {
$t0 = f447(1074464, 31);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074495, 58);
return $t2;
}

function f1127($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f764($l1, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$l2 = ($l3 & 0xFFFFFFFF);
$t1 = f353($l2);
$t2 = $t1;
if ($t2) { break 1; }
$l0 = 0;
$t3 = (($l2 & 255) !== 109);
if ($t3) { break 2; }
} while (false);
$l0 = (int)((($l3 & 256) === 0));
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1128($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l10 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f878(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
f285($l2, $l1, 5);
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2; if ($t5 + 1 > $__hbN) __oob($t5);
$l7 = ord($__hbM[$t5]);
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = unpack('V', $__hbM, $t6)[1];
$t7 = $l8 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
$t8 = $l9 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 32);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t10 = $l9; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l9 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l8, 4, 32);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 24; $t17 = 4294967295; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l1 + 16; $t19 = $l7; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l5; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l10; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = $l6; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 17; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1129($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l4;
f346(($l4 + 32) & 0xFFFFFFFF, $l1);
f337($l1);
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = unpack('P', $__hbM, $t0)[1];
$t1 = (($l5 & 256) !== 0);
if ($t1) { break 1; }
$t2 = (((($l5 & 0xFFFFFFFF)) & 255) === 22);
if ($t2) { break 2; }
} while (false);
f348($l1, ($l4 + 32) & 0xFFFFFFFF);
$t3 = $l1 + 552; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 0);
if ($t4) { break 2; }
$t5 = f369($l1);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
f1130(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l4 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l4 + 16; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ord($__hbM[$t8]);
break 3;
} while (false);
f1131(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, 1, $l3);
$t9 = $l4 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
f376(($l4 + 32) & 0xFFFFFFFF);
$l2 = 33;
break 2;
} while (false);
f1132(($l4 + 24) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = $l4 + 24; if ($t11 + 1 > $__hbN) __oob($t11);
$l2 = ord($__hbM[$t11]);
} while (false);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l2; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$__hbG0 = ($l4 + 112) & 0xFFFFFFFF;
}

function f1130($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
f1082(($l3 + 12) & 0xFFFFFFFF, $l1);
$t1 = $l3 + 28; if ($t1 + 2 > $__hbN) __oob($t1);
$l5 = (ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8));
$t2 = $l1 + 553; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = $l1 + 553; $t4 = ((($l5 & 1) ? 64 : 0) | ((ord($__hbM[$t2])) & 251)) | (($l5 >> (6 & 31)) & 4); if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
$t5 = $l3 + 40; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 32; $t8 = 4; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l1 + 544; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 44; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f1083($l3, $l1, $l2, ($l3 + 12) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t12 = $l3; if ($t12 + 1 > $__hbN) __oob($t12);
$l2 = ord($__hbM[$t12]);
$t13 = $l3 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = $l1 + 553; $t15 = $l4; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = $l2; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1131($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$t0 = f1092($l1, $l2, $l3, 3);
$l3 = $t0;
do {
$t1 = (($l4 & 255) === 0);
if ($t1) { break 1; }
do {
do {
$t2 = $l3 + 66; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l3 + 44; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (unpack('V', $__hbM, $t5)[1]) + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f1377(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t6)[1]);
$l4 = $t7;
break 2;
} while (false);
$t8 = $l3 + 65; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 0);
if ($t9) { break 2; }
$t10 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l3 + 44; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = (unpack('V', $__hbM, $t11)[1]) + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f1378(unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t12)[1]);
$l4 = $t13;
} while (false);
f306(($l1 + 320) & 0xFFFFFFFF, $l4);
} while (false);
$t14 = $l0 + 4; $t15 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 33; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
}

function f1132($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f830(($l2 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 28; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
do {
do {
do {
do {
$t2 = $l2 + 24; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = ($l5 !== 7);
if ($t3) { break 1; }
$t4 = f334($l1, 99);
$t5 = $t4;
if ($t5) { break 2; }
} while (false);
f971(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l5, $l4);
$l4 = 6;
$t6 = $l2 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
break 2;
} while (false);
$t7 = $l4 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l2 + 32; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l4 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 40; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = unpack('V', $__hbM, $t14)[1];
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 2);
$t15 = $l1 + 548; if ($t15 + 4 > $__hbN) __oob($t15);
$l7 = unpack('V', $__hbM, $t15)[1];
$t16 = $l2 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$l8 = unpack('V', $__hbM, $t16)[1];
$t17 = $l2 + 8; if ($t17 + 1 > $__hbN) __oob($t17);
$l9 = ord($__hbM[$t17]);
do {
do {
$t18 = $l1 + 544; if ($t18 + 4 > $__hbN) __oob($t18);
$l10 = unpack('V', $__hbM, $t18)[1];
$t19 = $l10 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
$t20 = $l4 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l1 < 44);
if ($t21) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t22 = $l4; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ($l1 < (unpack('V', $__hbM, $t22)[1]));
if ($t23) { break 1; }
$t24 = $l4 + 16; $t25 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
break 2;
} while (false);
$t26 = f2853($l10, 4, 44);
$l1 = $t26;
$t27 = ($l1 === 0);
if ($t27) { break 3; }
} while (false);
$t28 = $l1 + 12; $t29 = $l5; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 8; $t31 = $l6; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 4; $t33 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = $l3; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 32; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l1 + 16; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l2 + 40; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l1 + 24; $t41 = unpack('V', $__hbM, $t39)[1]; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 40; $t43 = 4294967295; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 36; $t45 = $l8; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 32; $t47 = $l9; if ($t46 + 1 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255);
$t48 = $l1 + 28; $t49 = 4294967295; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$l4 = 11;
} while (false);
$t50 = $l0 + 4; $t51 = $l1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l4; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1133($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f1029($l1);
$t1 = $l0 + 4; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = 0; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
}

function f1134($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f337($l1);
do {
do {
$t1 = f791($l1);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
f876(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$l8 = unpack('P', $__hbM, $t4)[1];
} while (false);
f807($l1);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = $l6 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 36);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t10 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l6 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l5, 4, 36);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 16; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 8; $t19 = $l8; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l1 + 4; $t21 = $l4; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; $t23 = $l7; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 20; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l1 + 20; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l2 + 28; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l1 + 28; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 32; $t31 = 4294967295; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 1; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1135($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
f337($l1);
do {
do {
$t1 = $l1 + 552; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) !== 17);
if ($t4) { break 1; }
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3 + 24; $t7 = 3; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l3 + 16; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l3 + 20; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f422(($l3 + 28) & 0xFFFFFFFF, $l2, ($l3 + 16) & 0xFFFFFFFF);
$t13 = $l3 + 44; $t14 = 512; if ($t13 + 2 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255);
f1136($l3, $l1, $l4, ($l3 + 28) & 0xFFFFFFFF);
$t15 = $l3 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l4 = unpack('V', $__hbM, $t15)[1];
$l1 = 37;
break 2;
} while (false);
f972(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, 2, $l2);
$l1 = 32;
$t16 = $l3 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$l4 = unpack('V', $__hbM, $t16)[1];
} while (false);
$t17 = $l0 + 4; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1136($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
f337($l1);
f891(($l4 + 4) & 0xFFFFFFFF, $l1);
f1226(($l4 + 32) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 548; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
f483($l1, $l3, 513, 1);
$t1 = $l3 + 16; if ($t1 + 2 > $__hbN) __oob($t1);
$l3 = (ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8));
do {
do {
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l6 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = $l7 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l1 < 76);
if ($t5) { break 1; }
$l1 = (($l1 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t6 = $l7; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l1 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l7 + 16; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l6, 4, 76);
$l1 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 4; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 4; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l1 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l4 + 12; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l1 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l4 + 20; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l1 + 24; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l4 + 28; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l1 + 32; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 32; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l1 + 36; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l4 + 40; if ($t31 + 8 > $__hbN) __oob($t31);
$t32 = $l1 + 44; $t33 = unpack('P', $__hbM, $t31)[1]; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l4 + 48; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l1 + 52; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l4 + 56; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l1 + 60; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l1 + 73; $t41 = $l3 & 1; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$t42 = $l1 + 68; $t43 = 4294967295; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 72; $t45 = ($l3 >> (9 & 31)) & 1; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l0 + 4; $t47 = $l1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0; $t49 = 37; if ($t48 + 1 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
}

function f1137($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l1 < 12);
if ($t5) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l1 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l4, 4, 12);
$l1 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 8; $t13 = 4294967295; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 4; $t15 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = 5; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
}

function f1138($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = (((unpack('P', $__hbM, $t1)[1]) & 256) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l9 = unpack('P', $__hbM, $t4)[1];
$t5 = f1139(1069448, 5, $l3, unpack('V', $__hbM, $t3)[1], ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
f830(($l2 + 8) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$l5 = ord($__hbM[$t7]);
f807($l1);
$t8 = $l1 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l6 = unpack('V', $__hbM, $t8)[1];
do {
do {
$t9 = $l1 + 544; if ($t9 + 4 > $__hbN) __oob($t9);
$l7 = unpack('V', $__hbM, $t9)[1];
$t10 = $l7 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
$t11 = $l8 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l1 < 20);
if ($t12) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t13 = $l8; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l1 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l8 + 16; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$t17 = f2853($l7, 4, 20);
$l1 = $t17;
$t18 = $l1;
if ($t18) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l1 + 16; $t20 = 4294967295; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 8; $t22 = $l5; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l1 + 4; $t24 = $l6; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; $t26 = $l3; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 12; $t28 = $l4; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = 14; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1139($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 16; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 72; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 68; $t7 = ($l6 + 12) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1048748, ($l6 + 68) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 20) & 0xFFFFFFFF);
$l1 = $t8;
$t9 = $l6 + 24; $t10 = 14; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 20; $t12 = ($l6 + 12) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f743(($l6 + 68) & 0xFFFFFFFF, 1061999, ($l6 + 20) & 0xFFFFFFFF);
f2779(($l6 + 20) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF, $l2, $l3);
f393(($l6 + 44) & 0xFFFFFFFF, $l4, $l5, 1072432, 30);
$t13 = f440($l1, ($l6 + 20) & 0xFFFFFFFF);
$l1 = $t13;
$__hbG0 = ($l6 + 80) & 0xFFFFFFFF;
return $l1;
}

function f1140($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l10 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f878(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
f285($l2, $l1, 4);
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2; if ($t5 + 1 > $__hbN) __oob($t5);
$l7 = ord($__hbM[$t5]);
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = unpack('V', $__hbM, $t6)[1];
$t7 = $l8 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
$t8 = $l9 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 28);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t10 = $l9; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l9 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l8, 4, 28);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 24; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; $t19 = $l7; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l5; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l10; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = $l6; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 16; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1141($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
f346(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = unpack('P', $__hbM, $t0)[1];
f337($l1);
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$l3 = ord($__hbM[$t1]);
$t2 = ($l3 === 101);
if ($t2) { break 1; }
$t3 = ($l3 === 110);
if ($t3) { break 1; }
$t4 = $l1 + 553; if ($t4 + 1 > $__hbN) __oob($t4);
f1061($l2, $l1, ($l4 & 0xFFFFFFFF), (ord($__hbM[$t4])) >> (7 & 31));
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l3 = ord($__hbM[$t6]);
f376(($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
f1132(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l3 = ord($__hbM[$t8]);
} while (false);
$t9 = $l0 + 4; $t10 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l3; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
}

function f1142($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$l4 = 255;
$l5 = 0;
do {
$t1 = f334($l1, 134);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = f791($l1);
$t4 = $t3;
if ($t4) { break 1; }
$t5 = $l1 + 553; if ($t5 + 1 > $__hbN) __oob($t5);
$l6 = ord($__hbM[$t5]);
$t6 = $l1 + 553; $t7 = $l6 | 1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
f830(($l2 + 8) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 8; if ($t9 + 1 > $__hbN) __oob($t9);
$l4 = ord($__hbM[$t9]);
$t10 = $l1 + 553; $t11 = $l6; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
f807($l1);
} while (false);
do {
$t12 = $l1 + 553; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = (ord($__hbM[$t12])) & 8;
if ($t13) { break 1; }
f2788($l2, $l3, 6);
$t14 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l2 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f1143(unpack('V', $__hbM, $t14)[1], unpack('V', $__hbM, $t15)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t16);
} while (false);
$t17 = $l1 + 548; if ($t17 + 4 > $__hbN) __oob($t17);
$l7 = unpack('V', $__hbM, $t17)[1];
do {
do {
$t18 = $l1 + 544; if ($t18 + 4 > $__hbN) __oob($t18);
$l8 = unpack('V', $__hbM, $t18)[1];
$t19 = $l8 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l6 = unpack('V', $__hbM, $t19)[1];
$t20 = $l6 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l1 < 20);
if ($t21) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t22 = $l6; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ($l1 < (unpack('V', $__hbM, $t22)[1]));
if ($t23) { break 1; }
$t24 = $l6 + 16; $t25 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
break 2;
} while (false);
$t26 = f2853($l8, 4, 20);
$l1 = $t26;
$t27 = $l1;
if ($t27) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l1 + 16; $t29 = 4294967295; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 12; $t31 = $l5; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 8; $t33 = $l4; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l1 + 4; $t35 = $l7; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1; $t37 = $l3; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l1; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = 12; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1143($l0, $l1) {
$t0 = f509(1081679, 4, 1081683, 61);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1144($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f878(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
f287(($l2 + 16) & 0xFFFFFFFF, $l1, 109, 132);
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
do {
do {
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l6 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l7 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l1 < 40);
if ($t7) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t8 = $l7; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l1 < (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l7 + 16; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l6, 4, 40);
$l1 = $t12;
$t13 = $l1;
if ($t13) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l1 + 8; $t15 = $l4; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1; $t19 = $l8; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 16; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l1 + 16; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l2 + 24; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l1 + 24; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l1 + 32; $t27 = 4294967295; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1145($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f337($l1);
do {
do {
$t1 = f791($l1);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
f876(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$l8 = unpack('P', $__hbM, $t4)[1];
} while (false);
f807($l1);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = $l6 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 36);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t10 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l6 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l5, 4, 36);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 16; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 8; $t19 = $l8; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l1 + 4; $t21 = $l4; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1; $t23 = $l7; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 20; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l1 + 20; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l2 + 28; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l1 + 28; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 32; $t31 = 4294967295; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 2; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1146($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f807($l1);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l1 < 12);
if ($t5) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l1 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l4, 4, 12);
$l1 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 8; $t13 = 4294967295; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 4; $t15 = $l3; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = 3; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
}

function f1147($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l10 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 3);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
f283($l1, 37);
f878($l2, $l1);
$t3 = $l2 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$l6 = ord($__hbM[$t4]);
f352($l1, 134);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = unpack('V', $__hbM, $t6)[1];
$t7 = $l8 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
$t8 = $l9 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 28);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t10 = $l9; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l9 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l8, 4, 28);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 24; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; $t19 = $l6; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l7; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l10; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = $l5; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 12; $t29 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 4; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

